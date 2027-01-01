<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\TranscriptionJob;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AudioTranscriptionService
{
    public const MIN_SEGMENT_SECONDS = 0.51;
    public const MAX_SEGMENT_SECONDS = 15.0;
    public const FREE_DAILY_LIMIT = 100;
    public const FREE_MAX_MINUTES = 60;

    public const FREE_MODEL_CHAIN = [
        ['provider' => 'gemini', 'model' => 'gemini-2.5-flash', 'label' => 'Gemini 2.5 Flash (Free)'],
        ['provider' => 'gemini', 'model' => 'gemini-2.5-flash-lite', 'label' => 'Gemini 2.5 Flash-Lite (Free)'],
        ['provider' => 'gemini', 'model' => 'gemini-2.0-flash', 'label' => 'Gemini 2.0 Flash (Free)'],
        ['provider' => 'gemini', 'model' => 'gemini-2.0-flash-lite', 'label' => 'Gemini 2.0 Flash-Lite (Free)'],
        ['provider' => 'groq', 'model' => 'whisper-large-v3-turbo', 'label' => 'Groq Whisper Large v3 Turbo (Free)'],
        ['provider' => 'groq', 'model' => 'whisper-large-v3', 'label' => 'Groq Whisper Large v3 (Free)'],
        ['provider' => 'hf', 'model' => 'openai/whisper-large-v3-turbo', 'label' => 'HF Whisper Large v3 Turbo (Free)'],
        ['provider' => 'hf', 'model' => 'openai/whisper-large-v3', 'label' => 'HF Whisper Large v3 (Free)'],
        ['provider' => 'local', 'model' => 'tiny', 'label' => 'Local Faster-Whisper Tiny (Keyless)'],
    ];

    public static function getProviderStatus(): array
    {
        $geminiKey = self::getGeminiApiKey();
        $groqKey = self::getGroqApiKey();
        $openaiKey = self::getOpenAiApiKey();
        $hfKey = self::getHfApiKey();

        $activeProvider = $geminiKey !== ''
            ? 'gemini'
            : ($groqKey !== ''
                ? 'groq'
                : ($hfKey !== ''
                    ? 'huggingface'
                    : ($openaiKey !== '' ? 'openai' : 'free_local')));

        $dailyUsed = TranscriptionJob::whereDate('created_at', today())->count();
        $dailyLimit = self::FREE_DAILY_LIMIT;

        return [
            'gemini_configured' => $geminiKey !== '',
            'groq_configured' => $groqKey !== '',
            'openai_configured' => $openaiKey !== '',
            'hf_configured' => $hfKey !== '',
            'any_configured' => true,
            'is_free_tier' => $activeProvider === 'free_local',
            'active_provider' => $activeProvider,
            'fallback_models_count' => count(self::FREE_MODEL_CHAIN),
            'daily_limit' => $dailyLimit,
            'daily_used' => $dailyUsed,
            'daily_remaining' => max(0, $dailyLimit - $dailyUsed),
            'max_minutes' => self::FREE_MAX_MINUTES,
        ];
    }

    public static function getGeminiApiKey(): string
    {
        $setting = trim((string) SiteSetting::getValue('transcription_gemini_api_key', ''));
        if ($setting !== '') {
            return $setting;
        }
        return trim((string) env('GEMINI_API_KEY', ''));
    }

    public static function getGroqApiKey(): string
    {
        $setting = trim((string) SiteSetting::getValue('transcription_groq_api_key', ''));
        if ($setting !== '') {
            return $setting;
        }
        return trim((string) env('GROQ_API_KEY', ''));
    }

    public static function getOpenAiApiKey(): string
    {
        $setting = trim((string) SiteSetting::getValue('transcription_openai_api_key', ''));
        if ($setting !== '') {
            return $setting;
        }
        return trim((string) env('OPENAI_API_KEY', ''));
    }

    public static function getHfApiKey(): string
    {
        $setting = trim((string) SiteSetting::getValue('transcription_hf_api_key', ''));
        if ($setting !== '') {
            return $setting;
        }
        return trim((string) env('HF_API_TOKEN', ''));
    }

    public function processJob(TranscriptionJob $job): TranscriptionJob
    {
        // Atomically claim the job so queue:work and spawned artisan workers never run it twice simultaneously
        $claimed = TranscriptionJob::where('id', $job->id)
            ->whereIn('status', ['pending', 'failed'])
            ->update([
                'status' => 'processing',
                'started_at' => now(),
                'error_message' => null,
            ]);

        if ($claimed === 0) {
            return $job->fresh();
        }

        $job->refresh();

        try {
            $absolutePath = $job->resolveAudioDiskPath();
            if (!$absolutePath || !is_file($absolutePath)) {
                throw new \RuntimeException(
                    'Uploaded audio file not found on disk: ' . $job->file_path . '. If the server restarted on ephemeral storage, please re-upload the audio file.'
                );
            }

            $detectedDuration = $this->detectAudioDuration($absolutePath);
            $rawResult = $this->transcribeWithBestProvider($absolutePath, $job);

            $rawSegments = $rawResult['segments'] ?? [];
            $duration = $detectedDuration > 0
                ? $detectedDuration
                : (float) ($rawResult['duration'] ?? 0);

            if ($duration <= 0 && !empty($rawSegments)) {
                $lastEnd = max(array_map(fn ($s) => (float) ($s['end'] ?? 0), $rawSegments));
                $duration = $lastEnd;
            }

            $normalizedSegments = $this->normalizeSegments($rawSegments, $duration);
            if ($duration <= 0 && !empty($normalizedSegments)) {
                $duration = (float) end($normalizedSegments)['end'];
            }

            $duration = round(max(0, $duration), 2);

            $finalOutput = [[
                'language' => $job->language,
                'language_code' => $job->language_code,
                'audio_id' => $job->audio_id,
                'duration' => $duration,
                'segments' => $normalizedSegments,
            ]];

            $job->update([
                'status' => 'completed',
                'provider' => $rawResult['provider'] ?? 'unknown',
                'duration' => $duration,
                'segments_json' => $normalizedSegments,
                'result_json' => $finalOutput,
                'completed_at' => now(),
            ]);

            if (!app()->runningUnitTests()) {
                try {
                    GoogleSheetSyncService::syncFullDatabase();
                } catch (\Throwable $syncEx) {
                    Log::debug('Post-transcription Google Sheet sync skipped: ' . $syncEx->getMessage());
                }
            }
        } catch (\Throwable $e) {
            Log::error('TranscriptionJob #' . $job->id . ' failed: ' . $e->getMessage(), [
                'audio_id' => $job->audio_id,
                'trace' => $e->getTraceAsString(),
            ]);

            $job->update([
                'status' => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 2000),
                'completed_at' => now(),
            ]);
        }

        return $job->fresh();
    }

    protected function transcribeWithBestProvider(string $absolutePath, TranscriptionJob $job): array
    {
        $geminiKey = self::getGeminiApiKey();
        $groqKey = self::getGroqApiKey();
        $hfKey = self::getHfApiKey();
        $openaiKey = self::getOpenAiApiKey();
        $customGeminiModel = trim((string) SiteSetting::getValue('transcription_gemini_model', ''));

        $candidates = [];
        if ($geminiKey !== '' && $customGeminiModel !== '') {
            $candidates[] = ['provider' => 'gemini', 'model' => $customGeminiModel, 'label' => 'Gemini ' . $customGeminiModel];
        }

        foreach (self::FREE_MODEL_CHAIN as $item) {
            if (!empty($item['only_lang']) && $item['only_lang'] !== $job->language_code) {
                continue;
            }
            if ($item['provider'] === 'gemini' && $geminiKey === '') {
                continue;
            }
            if ($item['provider'] === 'groq' && $groqKey === '') {
                continue;
            }
            if ($item['provider'] === 'hf' && $hfKey === '') {
                continue;
            }
            if ($item['provider'] === 'gemini' && $item['model'] === $customGeminiModel) {
                continue;
            }
            $candidates[] = $item;
        }

        if ($openaiKey !== '') {
            $candidates[] = ['provider' => 'openai', 'model' => 'whisper-1', 'label' => 'OpenAI Whisper-1'];
        }

        $errors = [];
        foreach ($candidates as $candidate) {
            $provider = $candidate['provider'];
            $model = $candidate['model'];

            try {
                $result = match ($provider) {
                    'gemini' => $this->transcribeWithGemini($absolutePath, $job, $geminiKey, $model),
                    'groq' => $this->transcribeWithWhisperEndpoint(
                        'https://api.groq.com/openai/v1/audio/transcriptions',
                        $groqKey,
                        $model,
                        'groq',
                        $absolutePath,
                        $job
                    ),
                    'hf' => $this->transcribeWithHuggingFace($absolutePath, $job, $model, $hfKey),
                    'local' => $this->transcribeWithFreeLocalEngine($absolutePath, $job, $model),
                    'openai' => $this->transcribeWithWhisperEndpoint(
                        'https://api.openai.com/v1/audio/transcriptions',
                        $openaiKey,
                        $model,
                        'openai',
                        $absolutePath,
                        $job
                    ),
                    default => throw new \RuntimeException("Unknown provider {$provider}"),
                };

                $sanitized = $this->enforceLanguageScript($result['segments'] ?? [], $job->language_code);
                if (empty($sanitized)) {
                    throw new \RuntimeException('Model returned empty or wrong-script segments for ' . $job->language_code);
                }

                $result['segments'] = $sanitized;
                return $result;
            } catch (\Throwable $e) {
                $msg = "{$provider}:{$model} -> " . mb_substr($e->getMessage(), 0, 180);
                $errors[] = $msg;
                Log::warning("Transcription fallback ({$job->audio_id}): {$msg}");
            }
        }

        throw new \RuntimeException('All transcription models failed. Last errors: ' . implode(' | ', array_slice($errors, -3)));
    }

    protected function enforceLanguageScript(array $segments, string $languageCode): array
    {
        $cleaned = [];
        foreach ($segments as $seg) {
            $text = trim((string) ($seg['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            if (in_array($languageCode, ['hi-IN', 'gu-IN'], true)) {
                // Strip stray Arabic/Urdu script characters so Hindi stays Devanagari and Gujarati stays Gujarati
                $text = (string) preg_replace('/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]+/u', '', $text);
                $text = trim((string) preg_replace('/\s+/u', ' ', $text));
            }
            if ($text === '') {
                continue;
            }
            $seg['text'] = $text;
            $cleaned[] = $seg;
        }
        return $cleaned;
    }

    protected function transcribeWithHuggingFace(string $absolutePath, TranscriptionJob $job, string $model, string $apiKey = ''): array
    {
        $mimeType = $this->resolveAudioMimeType($absolutePath, $job->mime_type);
        $endpoint = "https://router.huggingface.co/hf-inference/models/{$model}";
        $bytes = file_get_contents($absolutePath);
        if ($bytes === false || $bytes === '') {
            throw new \RuntimeException('Could not read audio bytes for HuggingFace inference.');
        }

        $req = Http::timeout(120)->withHeaders([
            'Content-Type' => $mimeType,
            'Accept' => 'application/json',
        ]);
        if ($apiKey !== '') {
            $req = $req->withToken($apiKey);
        }

        $response = $req->withBody($bytes, $mimeType)->post($endpoint);
        if (!$response->successful()) {
            throw new \RuntimeException('HF API error (' . $response->status() . '): ' . mb_substr($response->body(), 0, 250));
        }

        $data = $response->json();
        $segments = [];
        $idx = 1;

        if (is_array($data['chunks'] ?? null)) {
            foreach ($data['chunks'] as $chunk) {
                $text = trim((string) ($chunk['text'] ?? ''));
                if ($text === '') {
                    continue;
                }
                $ts = $chunk['timestamp'] ?? [0, 5];
                $start = round((float) ($ts[0] ?? 0), 2);
                $end = round((float) ($ts[1] ?? ($start + 4.0)), 2);
                $segments[] = [
                    'segment_id' => $idx++,
                    'start' => $start,
                    'end' => max($start + 0.6, $end),
                    'speaker_id' => 'speaker_1',
                    'text' => $text,
                    'tags' => $this->inferTags($text),
                ];
            }
        } elseif (!empty($data['text'])) {
            $text = trim((string) $data['text']);
            $dur = max(1.0, $this->detectAudioDuration($absolutePath));
            $segments[] = [
                'segment_id' => 1,
                'start' => 0.0,
                'end' => $dur,
                'speaker_id' => 'speaker_1',
                'text' => $text,
                'tags' => $this->inferTags($text),
            ];
        }

        if (empty($segments)) {
            throw new \RuntimeException('HuggingFace returned empty transcription.');
        }

        return [
            'provider' => 'hf:' . $model,
            'duration' => 0.0,
            'segments' => $segments,
        ];
    }

    protected function transcribeWithFreeLocalEngine(string $absolutePath, TranscriptionJob $job, string $modelSize = 'tiny'): array
    {
        $todayCount = TranscriptionJob::whereDate('created_at', today())
            ->where('id', '!=', $job->id)
            ->count();
        if ($todayCount >= self::FREE_DAILY_LIMIT) {
            throw new \RuntimeException(
                'Free Built-in Engine daily limit reached (' . self::FREE_DAILY_LIMIT . '/' . self::FREE_DAILY_LIMIT . ' jobs today). Try again tomorrow or add an optional API key.'
            );
        }

        $scriptPath = base_path('scripts/transcribe_local.py');
        if (!is_file($scriptPath)) {
            throw new \RuntimeException('Local transcription script missing at scripts/transcribe_local.py.');
        }

        $langMeta = TranscriptionJob::SUPPORTED_LANGUAGES[$job->language_code] ?? TranscriptionJob::SUPPORTED_LANGUAGES['en-IN'];
        $whisperLang = $langMeta['whisper_code'];

        $pythonBin = $this->resolvePythonBinary();
        $cmd = sprintf(
            '%s %s %s %s %s 2>&1',
            escapeshellcmd($pythonBin),
            escapeshellarg($scriptPath),
            escapeshellarg($absolutePath),
            escapeshellarg($whisperLang),
            escapeshellarg($modelSize)
        );

        $rawOutput = @shell_exec($cmd);
        $decoded = is_string($rawOutput) ? json_decode(trim($rawOutput), true) : null;

        if (!is_array($decoded) && is_string($rawOutput) && preg_match('/(\{[\s\S]*\})\s*$/', trim($rawOutput), $m)) {
            $decoded = json_decode($m[1], true);
        }

        if (!is_array($decoded)) {
            $tail = mb_substr(trim((string) $rawOutput), -600);
            throw new \RuntimeException("Free Built-in Engine ({$modelSize}) failed: " . $tail);
        }

        if (!empty($decoded['error'])) {
            throw new \RuntimeException("Free Built-in Engine ({$modelSize}) error: " . $decoded['error']);
        }

        $segments = [];
        foreach ($decoded['segments'] ?? [] as $idx => $seg) {
            $text = trim((string) ($seg['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $segments[] = [
                'segment_id' => $idx + 1,
                'start' => round((float) ($seg['start'] ?? 0), 2),
                'end' => round((float) ($seg['end'] ?? 0), 2),
                'speaker_id' => (string) ($seg['speaker_id'] ?? 'speaker_1'),
                'text' => $text,
                'tags' => $this->inferTags($text),
            ];
        }

        return [
            'provider' => 'free_local:faster-whisper-' . $modelSize,
            'duration' => (float) ($decoded['duration'] ?? 0),
            'segments' => $segments,
        ];
    }

    protected function resolvePythonBinary(): string
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            return 'python';
        }
        $check = @shell_exec('command -v python3 2>/dev/null');
        return is_string($check) && trim($check) !== '' ? trim($check) : 'python3';
    }

    protected function transcribeWithGemini(string $absolutePath, TranscriptionJob $job, string $apiKey, string $model = 'gemini-2.5-flash'): array
    {
        $mimeType = $this->resolveAudioMimeType($absolutePath, $job->mime_type);
        $fileSize = filesize($absolutePath) ?: 0;
        $prompt = $this->buildGeminiPrompt($job->language, $job->language_code);

        $uploadedFileName = null;
        try {
            if ($fileSize > 14 * 1024 * 1024) {
                $uploaded = $this->uploadToGeminiFilesApi($absolutePath, $mimeType, $job->original_filename, $apiKey);
                $uploadedFileName = $uploaded['name'] ?? null;
                $fileUri = $uploaded['uri'] ?? '';
                if ($fileUri === '') {
                    throw new \RuntimeException('Gemini Files API did not return a file URI.');
                }

                $audioPart = [
                    'file_data' => [
                        'mime_type' => $mimeType,
                        'file_uri' => $fileUri,
                    ],
                ];
            } else {
                $audioPart = [
                    'inline_data' => [
                        'mime_type' => $mimeType,
                        'data' => base64_encode((string) file_get_contents($absolutePath)),
                    ],
                ];
            }

            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

            $response = Http::timeout(600)->post($endpoint, [
                'contents' => [[
                    'parts' => [
                        $audioPart,
                        ['text' => $prompt],
                    ],
                ]],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json',
                ],
            ]);

            if (!$response->successful()) {
                throw new \RuntimeException('Gemini API error (' . $response->status() . '): ' . mb_substr($response->body(), 0, 500));
            }

            $payload = $response->json();
            $parts = $payload['candidates'][0]['content']['parts'] ?? [];
            $decoded = null;
            $rawTextFallback = '';

            foreach ($parts as $part) {
                if (!empty($part['thought'])) {
                    continue;
                }
                $partText = (string) ($part['text'] ?? '');
                if ($partText === '') {
                    continue;
                }
                $rawTextFallback = $partText;
                $candidateJson = $this->extractJsonFromText($partText);
                if (is_array($candidateJson)) {
                    $decoded = $candidateJson;
                    break;
                }
            }

            if (!is_array($decoded) && $rawTextFallback !== '') {
                $decoded = $this->extractJsonFromText($rawTextFallback);
            }

            if (!is_array($decoded)) {
                $finishReason = $payload['candidates'][0]['finishReason'] ?? 'unknown';
                throw new \RuntimeException("Gemini returned non-JSON transcription output (finishReason: {$finishReason}).");
            }

            // Handle both [{...segments...}] and {segments: [...]}
            if (isset($decoded[0]) && is_array($decoded[0]) && isset($decoded[0]['segments'])) {
                $entry = $decoded[0];
            } else {
                $entry = $decoded;
            }

            return [
                'provider' => 'gemini:' . $model,
                'duration' => (float) ($entry['duration'] ?? 0),
                'segments' => is_array($entry['segments'] ?? null) ? $entry['segments'] : [],
            ];
        } finally {
            if ($uploadedFileName) {
                try {
                    Http::timeout(15)->delete(
                        'https://generativelanguage.googleapis.com/v1beta/' . ltrim($uploadedFileName, '/') . '?key=' . urlencode($apiKey)
                    );
                } catch (\Throwable $ignore) {
                }
            }
        }
    }

    protected function uploadToGeminiFilesApi(string $absolutePath, string $mimeType, string $displayName, string $apiKey): array
    {
        $fileSize = filesize($absolutePath);
        $initResponse = Http::timeout(60)
            ->withHeaders([
                'X-Goog-Upload-Protocol' => 'resumable',
                'X-Goog-Upload-Command' => 'start',
                'X-Goog-Upload-Header-Content-Length' => (string) $fileSize,
                'X-Goog-Upload-Header-Content-Type' => $mimeType,
                'Content-Type' => 'application/json',
            ])
            ->post('https://generativelanguage.googleapis.com/upload/v1beta/files?key=' . urlencode($apiKey), [
                'file' => ['display_name' => $displayName],
            ]);

        if (!$initResponse->successful()) {
            throw new \RuntimeException('Gemini upload init failed (' . $initResponse->status() . ').');
        }

        $uploadUrl = $initResponse->header('X-Goog-Upload-URL') ?: $initResponse->header('x-goog-upload-url');
        if (!$uploadUrl) {
            throw new \RuntimeException('Gemini upload URL missing in response headers.');
        }

        $stream = fopen($absolutePath, 'rb');
        try {
            $uploadResponse = Http::timeout(600)
                ->withHeaders([
                    'Content-Length' => (string) $fileSize,
                    'X-Goog-Upload-Offset' => '0',
                    'X-Goog-Upload-Command' => 'upload, finalize',
                ])
                ->withBody(stream_get_contents($stream), $mimeType)
                ->post($uploadUrl);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if (!$uploadResponse->successful()) {
            throw new \RuntimeException('Gemini file upload failed (' . $uploadResponse->status() . ').');
        }

        $fileInfo = $uploadResponse->json('file') ?? $uploadResponse->json();
        $name = $fileInfo['name'] ?? '';
        $state = $fileInfo['state'] ?? 'ACTIVE';

        $attempts = 0;
        while ($state === 'PROCESSING' && $attempts < 30 && $name !== '') {
            sleep(2);
            $attempts++;
            $check = Http::timeout(20)->get('https://generativelanguage.googleapis.com/v1beta/' . ltrim($name, '/') . '?key=' . urlencode($apiKey));
            if ($check->successful()) {
                $fileInfo = $check->json();
                $state = $fileInfo['state'] ?? $state;
            }
        }

        if ($state === 'FAILED') {
            throw new \RuntimeException('Gemini file processing failed.');
        }

        return $fileInfo;
    }

    protected function transcribeWithWhisperEndpoint(
        string $endpoint,
        string $apiKey,
        string $model,
        string $providerName,
        string $absolutePath,
        TranscriptionJob $job
    ): array {
        $langMeta = TranscriptionJob::SUPPORTED_LANGUAGES[$job->language_code] ?? TranscriptionJob::SUPPORTED_LANGUAGES['en-IN'];
        $whisperLang = $langMeta['whisper_code'];

        $uploadPath = $absolutePath;
        $uploadFilename = $job->original_filename ?: ($job->audio_id . '.mp3');
        $tempCompressed = null;

        // Whisper HTTP endpoints (Groq / OpenAI) enforce a 25MB payload limit; compress if larger
        if ((filesize($absolutePath) ?: 0) > 24 * 1024 * 1024) {
            $tmpMp3 = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'rg_whisper_' . $job->id . '_' . uniqid() . '.mp3';
            $cmd = sprintf(
                'ffmpeg -y -i %s -vn -ar 16000 -ac 1 -b:a 32k %s 2>&1',
                escapeshellarg($absolutePath),
                escapeshellarg($tmpMp3)
            );
            @shell_exec($cmd);
            if (is_file($tmpMp3) && filesize($tmpMp3) > 0) {
                $tempCompressed = $tmpMp3;
                $uploadPath = $tmpMp3;
                $uploadFilename = ($job->audio_id ?: 'audio') . '.mp3';
            }
        }

        $stream = fopen($uploadPath, 'rb');
        try {
            $response = Http::timeout(600)
                ->withToken($apiKey)
                ->attach('file', $stream, $uploadFilename)
                ->post($endpoint, [
                    'model' => $model,
                    'language' => $whisperLang,
                    'response_format' => 'verbose_json',
                    'temperature' => '0',
                    'prompt' => "Transcribe verbatim in {$job->language} ({$job->language_code}) with accurate punctuation (?, ., !, ,). Preserve short reactions like hmm, ha ha.",
                ]);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
            if ($tempCompressed && is_file($tempCompressed)) {
                @unlink($tempCompressed);
            }
        }

        if (!$response->successful()) {
            throw new \RuntimeException(strtoupper($providerName) . ' Whisper error (' . $response->status() . '): ' . mb_substr($response->body(), 0, 500));
        }

        $data = $response->json();
        $segments = [];
        $idx = 1;
        foreach ($data['segments'] ?? [] as $seg) {
            $text = trim((string) ($seg['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $segments[] = [
                'segment_id' => $idx++,
                'start' => round((float) ($seg['start'] ?? 0), 2),
                'end' => round((float) ($seg['end'] ?? 0), 2),
                'speaker_id' => 'speaker_1',
                'text' => $text,
                'tags' => $this->inferTags($text),
            ];
        }

        return [
            'provider' => $providerName . ':' . $model,
            'duration' => (float) ($data['duration'] ?? 0),
            'segments' => $segments,
        ];
    }

    protected function buildGeminiPrompt(string $language, string $languageCode): string
    {
        return <<<PROMPT
You are an expert ASR (Automatic Speech Recognition) transcriber and conversational annotator following Annote ASR (asr.annoteapp.com) standards.

Transcribe the attached audio with 98-100% verbatim accuracy in {$language} ({$languageCode}).
Rules:
1. Language & Script:
   - If language_code is en-IN: transcribe in English (Latin script).
   - If language_code is hi-IN: transcribe in Hindi (Devanagari script; keep common English loanwords naturally if spoken).
   - If language_code is gu-IN: transcribe in Gujarati (Gujarati script).
2. Punctuation & Reactions:
   - Use accurate punctuation (?, ., !, ,) matching speaker tone and intent.
3. Segmentation (CRITICAL):
   - Segment naturally by speaker turns and speech pauses.
   - Short backchannels/reactions like "hmm", "ha ha", "haan", "okay", "हम्म", "हाँ", "હા", "હમ્મ" MUST be their own separate single segment when spoken as standalone reactions.
   - Otherwise, keep full sentences or natural clauses together.
   - EVERY segment MUST be strictly > 0.5 seconds and <= 15.0 seconds long (end - start > 0.5 and end - start <= 15.0). If a speaker speaks longer than 15 seconds, split at a natural sentence or clause boundary.
4. Speaker Diarization:
   - Label speakers consistently as "speaker_1", "speaker_2", etc.
5. Annotation Tags:
   - Include relevant tags in "tags" array for each segment, e.g. ["speech"], ["speech", "greeting"], ["speech", "question"], ["speech", "exclamation"], ["speech", "backchannel"], ["speech", "laughter"], ["speech", "closing"].

Return ONLY valid JSON matching this exact structure:
{
  "duration": <total_audio_duration_seconds>,
  "segments": [
    {
      "segment_id": 1,
      "start": 0.0,
      "end": 4.2,
      "speaker_id": "speaker_1",
      "text": "Good morning, how are you today?",
      "tags": ["speech", "greeting", "question"]
    }
  ]
}
PROMPT;
    }

    /**
     * Enforces Annote ASR segment constraints:
     * - Every segment > 0.5s and <= 15.0s
     * - Sequential segment_id starting at 1
     * - Valid speaker_id and non-empty tags
     */
    public function normalizeSegments(array $rawSegments, float $totalDuration = 0.0): array
    {
        $cleaned = [];
        foreach ($rawSegments as $seg) {
            if (!is_array($seg)) {
                continue;
            }
            $text = trim((string) ($seg['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $start = max(0.0, (float) ($seg['start'] ?? 0));
            $end = max($start, (float) ($seg['end'] ?? $start));
            $speaker = trim((string) ($seg['speaker_id'] ?? 'speaker_1')) ?: 'speaker_1';
            $tags = is_array($seg['tags'] ?? null) && !empty($seg['tags'])
                ? array_values(array_unique(array_map('strval', $seg['tags'])))
                : $this->inferTags($text);

            $cleaned[] = [
                'start' => $start,
                'end' => $end,
                'speaker_id' => $speaker,
                'text' => $text,
                'tags' => $tags,
            ];
        }

        // Split any segment > 15.0s into <= 15.0s chunks
        $splitSegments = [];
        foreach ($cleaned as $seg) {
            $segDuration = $seg['end'] - $seg['start'];
            if ($segDuration <= self::MAX_SEGMENT_SECONDS) {
                $splitSegments[] = $seg;
                continue;
            }

            $chunks = $this->splitLongSegment($seg);
            foreach ($chunks as $chunk) {
                $splitSegments[] = $chunk;
            }
        }

        // Ensure every segment is > 0.5s (MIN_SEGMENT_SECONDS)
        $final = [];
        $count = count($splitSegments);
        for ($i = 0; $i < $count; $i++) {
            $seg = $splitSegments[$i];
            $dur = $seg['end'] - $seg['start'];

            if ($dur <= 0.5) {
                $nextStart = ($i + 1 < $count) ? $splitSegments[$i + 1]['start'] : ($totalDuration > 0 ? $totalDuration : $seg['start'] + 0.6);
                $maxPossibleEnd = max($seg['start'] + self::MIN_SEGMENT_SECONDS, $nextStart);
                $candidateEnd = min($maxPossibleEnd, $seg['start'] + 0.75);
                if ($totalDuration > 0) {
                    $candidateEnd = min($candidateEnd, $totalDuration);
                }

                if (($candidateEnd - $seg['start']) > 0.5) {
                    $seg['end'] = $candidateEnd;
                } elseif (!empty($final) && $final[count($final) - 1]['speaker_id'] === $seg['speaker_id']
                    && ($seg['end'] - $final[count($final) - 1]['start']) <= self::MAX_SEGMENT_SECONDS
                    && !$this->isBackchannel($seg['text'])) {
                    // Merge tiny fragment with previous same-speaker segment
                    $prevIdx = count($final) - 1;
                    $final[$prevIdx]['end'] = max($final[$prevIdx]['end'], $seg['end']);
                    $final[$prevIdx]['text'] = trim($final[$prevIdx]['text'] . ' ' . $seg['text']);
                    $final[$prevIdx]['tags'] = array_values(array_unique(array_merge($final[$prevIdx]['tags'], $seg['tags'])));
                    continue;
                } else {
                    $seg['end'] = $seg['start'] + self::MIN_SEGMENT_SECONDS;
                }
            }

            $seg['start'] = round($seg['start'], 2);
            $seg['end'] = round($seg['end'], 2);
            $seg['tags'] = array_values(array_unique(array_merge(['speech'], $seg['tags'])));
            $final[] = $seg;
        }

        // Re-index segment_id sequentially
        $result = [];
        foreach ($final as $index => $seg) {
            $result[] = [
                'segment_id' => $index + 1,
                'start' => $seg['start'],
                'end' => $seg['end'],
                'speaker_id' => $seg['speaker_id'],
                'text' => $seg['text'],
                'tags' => $seg['tags'],
            ];
        }

        return $result;
    }

    protected function splitLongSegment(array $seg): array
    {
        $totalDur = $seg['end'] - $seg['start'];
        $numChunks = (int) ceil($totalDur / 12.0); // Target ~12s chunks so all are safely <= 15s
        $words = preg_split('/\s+/u', $seg['text'], -1, PREG_SPLIT_NO_EMPTY) ?: [$seg['text']];
        $wordCount = count($words);

        if ($wordCount <= 1 || $numChunks <= 1) {
            $chunks = [];
            $cursor = $seg['start'];
            while ($cursor < $seg['end']) {
                $chunkEnd = min($seg['end'], $cursor + 12.0);
                if (($chunkEnd - $cursor) <= 0.5 && !empty($chunks)) {
                    $chunks[count($chunks) - 1]['end'] = min($seg['end'], $chunks[count($chunks) - 1]['end'] + ($chunkEnd - $cursor));
                    break;
                }
                $chunks[] = [
                    'start' => $cursor,
                    'end' => $chunkEnd,
                    'speaker_id' => $seg['speaker_id'],
                    'text' => $seg['text'],
                    'tags' => $seg['tags'],
                ];
                $cursor = $chunkEnd;
            }
            return $chunks;
        }

        $wordsPerChunk = (int) ceil($wordCount / $numChunks);
        $wordChunks = array_chunk($words, max(1, $wordsPerChunk));
        $chunks = [];
        $cursor = $seg['start'];

        foreach ($wordChunks as $idx => $chunkWords) {
            $fraction = count($chunkWords) / $wordCount;
            $chunkDur = ($idx === count($wordChunks) - 1)
                ? ($seg['end'] - $cursor)
                : max(self::MIN_SEGMENT_SECONDS, min(14.5, $totalDur * $fraction));
            $chunkEnd = min($seg['end'], $cursor + $chunkDur);
            $chunkText = implode(' ', $chunkWords);

            $chunks[] = [
                'start' => $cursor,
                'end' => $chunkEnd,
                'speaker_id' => $seg['speaker_id'],
                'text' => $chunkText,
                'tags' => $this->inferTags($chunkText),
            ];
            $cursor = $chunkEnd;
        }

        return $chunks;
    }

    public function inferTags(string $text): array
    {
        $tags = ['speech'];
        $lower = mb_strtolower(trim($text));

        if ($this->isBackchannel($text)) {
            $tags[] = 'backchannel';
        }
        if (preg_match('/\b(ha\s*ha|haha|hehe|lol)\b|हा\s*हा|હા\s*હા/iu', $lower)) {
            $tags[] = 'laughter';
        }
        if (preg_match('/\b(good\s+morning|good\s+afternoon|good\s+evening|hello|hi|hey|namaste|namaskar)\b|नमस्ते|नमस्कार|નમસ્તે/iu', $lower)) {
            $tags[] = 'greeting';
        }
        if (str_contains($text, '?')) {
            $tags[] = 'question';
        }
        if (str_contains($text, '!')) {
            $tags[] = 'exclamation';
        }
        if (preg_match('/\b(thank\s+you|thanks|bye|goodbye)\b|धन्यवाद|शुक्रिया|આભાર/iu', $lower)) {
            $tags[] = 'closing';
        }

        return array_values(array_unique($tags));
    }

    protected function isBackchannel(string $text): bool
    {
        $normalized = preg_replace('/[^\p{L}\p{N}\s]/u', '', mb_strtolower(trim($text)));
        $normalized = trim((string) $normalized);

        $backchannels = [
            'hmm', 'hm', 'hmmm', 'uh huh', 'uh-huh', 'mm', 'mhm',
            'ha', 'haan', 'ha ha', 'haha', 'ok', 'okay', 'acha', 'accha', 'yes', 'yeah', 'right',
            'जी', 'हाँ', 'हम्म', 'अच्छा', 'ठीक', 'हा हा',
            'હા', 'હમ્મ', 'ઠીક', 'અચ્છા', 'હા હા',
        ];

        return in_array($normalized, $backchannels, true);
    }

    protected function detectAudioDuration(string $absolutePath): float
    {
        // Try ffprobe if installed (e.g. in Docker / Linux / Windows with ffmpeg)
        $escaped = escapeshellarg($absolutePath);
        $cmd = "ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 {$escaped} 2>&1";
        $output = @shell_exec($cmd);
        if (is_string($output) && is_numeric(trim($output))) {
            return round((float) trim($output), 2);
        }

        // Pure PHP WAV header fallback
        $fp = @fopen($absolutePath, 'rb');
        if ($fp) {
            $header = fread($fp, 44);
            fclose($fp);
            if ($header && substr($header, 0, 4) === 'RIFF' && substr($header, 8, 4) === 'WAVE') {
                $byteRate = unpack('V', substr($header, 28, 4))[1] ?? 0;
                $size = filesize($absolutePath) ?: 0;
                if ($byteRate > 0 && $size > 44) {
                    return round(($size - 44) / $byteRate, 2);
                }
            }
        }

        return 0.0;
    }

    protected function resolveAudioMimeType(string $absolutePath, ?string $storedMime): string
    {
        $ext = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $map = [
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'm4a' => 'audio/mp4',
            'mp4' => 'audio/mp4',
            'aac' => 'audio/aac',
            'ogg' => 'audio/ogg',
            'oga' => 'audio/ogg',
            'opus' => 'audio/ogg',
            'flac' => 'audio/flac',
            'webm' => 'audio/webm',
        ];

        if (isset($map[$ext])) {
            return $map[$ext];
        }

        return $storedMime ?: 'audio/mpeg';
    }

    protected function extractJsonFromText(string $text): ?array
    {
        $trimmed = trim($text);
        if ($trimmed === '') {
            return null;
        }

        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/i', $trimmed, $matches)) {
            $decoded = json_decode(trim($matches[1]), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
