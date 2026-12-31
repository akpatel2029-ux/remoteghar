<?php

namespace App\Jobs;

use App\Models\TranscriptionJob;
use App\Services\AudioTranscriptionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessAudioTranscriptionJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 1800;
    public int $tries = 2;

    public function __construct(public int $transcriptionJobId)
    {
    }

    public function handle(AudioTranscriptionService $service): void
    {
        $job = TranscriptionJob::find($this->transcriptionJobId);
        if (!$job) {
            return;
        }

        $service->processJob($job);
    }
}
