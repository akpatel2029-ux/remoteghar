<?php

namespace App\Console\Commands;

use App\Models\TranscriptionJob;
use App\Services\AudioTranscriptionService;
use Illuminate\Console\Command;

class ProcessTranscriptionCommand extends Command
{
    protected $signature = 'transcription:process {id? : Optional TranscriptionJob ID to process}';
    protected $description = 'Process pending or specified audio transcription jobs in the background';

    public function handle(AudioTranscriptionService $service): int
    {
        $id = $this->argument('id');

        if ($id) {
            $job = TranscriptionJob::find($id);
            if (!$job) {
                $this->error("TranscriptionJob #{$id} not found.");
                return self::FAILURE;
            }
            $this->info("Processing TranscriptionJob #{$job->id} ({$job->audio_id})...");
            $result = $service->processJob($job);
            $this->info("Status: {$result->status}");
            return $result->status === 'completed' ? self::SUCCESS : self::FAILURE;
        }

        $pending = TranscriptionJob::where('status', 'pending')->orderBy('id')->get();
        if ($pending->isEmpty()) {
            $this->info('No pending transcription jobs.');
            return self::SUCCESS;
        }

        foreach ($pending as $job) {
            $this->info("Processing TranscriptionJob #{$job->id} ({$job->audio_id})...");
            $service->processJob($job);
        }

        return self::SUCCESS;
    }
}
