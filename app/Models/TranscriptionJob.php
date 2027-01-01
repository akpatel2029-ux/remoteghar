<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranscriptionJob extends Model
{
    protected $fillable = [
        'audio_id',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'language',
        'language_code',
        'duration',
        'status',
        'provider',
        'segments_json',
        'result_json',
        'error_message',
        'user_id',
        'project_id',
        'audio_share_token',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'duration' => 'float',
        'segments_json' => 'array',
        'result_json' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const SUPPORTED_LANGUAGES = [
        'en-IN' => [
            'language' => 'English',
            'language_code' => 'en-IN',
            'prefix' => 'ENG',
            'whisper_code' => 'en',
        ],
        'hi-IN' => [
            'language' => 'Hindi',
            'language_code' => 'hi-IN',
            'prefix' => 'HIN',
            'whisper_code' => 'hi',
        ],
        'gu-IN' => [
            'language' => 'Gujarati',
            'language_code' => 'gu-IN',
            'prefix' => 'GUJ',
            'whisper_code' => 'gu',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public static function generateAudioId(string $languageCode): string
    {
        $meta = self::SUPPORTED_LANGUAGES[$languageCode] ?? self::SUPPORTED_LANGUAGES['en-IN'];
        $prefix = $meta['prefix'];
        $count = self::where('language_code', $languageCode)->count() + 1;

        do {
            $candidate = sprintf('%s_%03d', $prefix, $count);
            $exists = self::where('audio_id', $candidate)->exists();
            $count++;
        } while ($exists);

        return $candidate;
    }

    public function ensureAudioShareToken(): string
    {
        if (!$this->audio_share_token) {
            $this->audio_share_token = \Illuminate\Support\Str::random(32);
            $this->save();
        }

        return $this->audio_share_token;
    }

    public function getAudioPublicUrl(): ?string
    {
        if (!$this->resolveAudioDiskPath()) {
            return null;
        }
        $token = $this->ensureAudioShareToken();
        return route('transcriptions.public-audio', ['transcriptionJob' => $this->id, 'token' => $token]);
    }

    /**
     * Resolves the absolute path to the uploaded audio file across local, private, legacy, and prefix-matched paths.
     */
    public function resolveAudioDiskPath(): ?string
    {
        $relative = ltrim((string) $this->file_path, '/\\');
        if ($relative === '') {
            return null;
        }

        $candidates = [
            \Illuminate\Support\Facades\Storage::disk('local')->path($relative),
            storage_path('app/private/' . $relative),
            storage_path('app/' . $relative),
            storage_path('app/public/' . $relative),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        // Prefix match in case restored from Google Sheet as transcriptions/<audio_id> without extension
        $dirs = [
            \Illuminate\Support\Facades\Storage::disk('local')->path('transcriptions'),
            storage_path('app/private/transcriptions'),
            storage_path('app/transcriptions'),
        ];
        $prefixes = array_values(array_filter([
            $this->audio_id ? $this->audio_id . '-' : null,
            $this->audio_id ? $this->audio_id . '.' : null,
            pathinfo($relative, PATHINFO_BASENAME) ? pathinfo($relative, PATHINFO_BASENAME) . '.' : null,
        ]));

        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            foreach ($prefixes as $prefix) {
                $matches = glob($dir . DIRECTORY_SEPARATOR . $prefix . '*');
                if (is_array($matches)) {
                    foreach ($matches as $match) {
                        if (is_file($match)) {
                            return $match;
                        }
                    }
                }
            }
        }

        return null;
    }

    public function getFormattedOutput(): array
    {
        if (is_array($this->result_json) && !empty($this->result_json)) {
            return $this->result_json;
        }

        return [[
            'language' => $this->language,
            'language_code' => $this->language_code,
            'audio_id' => $this->audio_id,
            'duration' => round((float) ($this->duration ?? 0), 2),
            'segments' => is_array($this->segments_json) ? $this->segments_json : [],
        ]];
    }
}
