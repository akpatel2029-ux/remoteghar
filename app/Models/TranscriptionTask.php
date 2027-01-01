<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranscriptionTask extends Model
{
    protected $fillable = [
        'transcription_job_id',
        'segment_id',
        'start',
        'end',
        'duration_seconds',
        'speaker_id',
        'original_text',
        'corrected_text',
        'tags_json',
        'corrected_tags_json',
        'hourly_rate',
        'earned_amount',
        'assigned_user_id',
        'share_token',
        'status',
        'user_notes',
        'admin_notes',
        'submitted_at',
        'reviewed_at',
    ];

    protected $casts = [
        'segment_id' => 'integer',
        'start' => 'float',
        'end' => 'float',
        'duration_seconds' => 'float',
        'tags_json' => 'array',
        'corrected_tags_json' => 'array',
        'hourly_rate' => 'float',
        'earned_amount' => 'float',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(TranscriptionJob::class, 'transcription_job_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public static function calculateSegmentAmount(float $durationSeconds, float $hourlyRate): float
    {
        if ($durationSeconds <= 0 || $hourlyRate <= 0) {
            return 0.0;
        }
        return round(($durationSeconds / 3600.0) * $hourlyRate, 2);
    }

    /**
     * Atomically allots the next single open segment task to a user (1 task at a time)
     * so multiple users receive different tasks concurrently and work through them sequentially.
     */
    public static function assignNextOpenTask(User $user, ?Project $project = null, ?int $transcriptionJobId = null): ?self
    {
        $jobIds = null;
        if ($project !== null) {
            $jobIds = TranscriptionJob::where('project_id', $project->id)->pluck('id');
            if ($jobIds->isEmpty() && !str_contains(strtolower((string) $project->service_type . ' ' . $project->title), 'transcription')) {
                return null;
            }
        }

        // If the user already has an active task in this scope, return it instead of hoarding more.
        $existingQuery = static::where('assigned_user_id', $user->id)
            ->whereIn('status', ['assigned', 'rejected'])
            ->orderBy('transcription_job_id')
            ->orderBy('segment_id')
            ->orderBy('id');

        if ($transcriptionJobId !== null) {
            $existingQuery->where('transcription_job_id', $transcriptionJobId);
        } elseif ($jobIds !== null && $jobIds->isNotEmpty()) {
            $existingQuery->whereIn('transcription_job_id', $jobIds);
        }

        $existing = $existingQuery->first();
        if ($existing) {
            return $existing;
        }

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $candidateQuery = static::whereNull('assigned_user_id')
                ->where('status', 'open')
                ->orderBy('transcription_job_id')
                ->orderBy('segment_id')
                ->orderBy('id');

            if ($transcriptionJobId !== null) {
                $candidateQuery->where('transcription_job_id', $transcriptionJobId);
            } elseif ($jobIds !== null && $jobIds->isNotEmpty()) {
                $candidateQuery->whereIn('transcription_job_id', $jobIds);
            }

            $candidate = $candidateQuery->first();
            if (!$candidate) {
                return null;
            }

            $claimed = static::where('id', $candidate->id)
                ->whereNull('assigned_user_id')
                ->where('status', 'open')
                ->update([
                    'assigned_user_id' => $user->id,
                    'status' => 'assigned',
                    'updated_at' => now(),
                ]);

            if ($claimed > 0) {
                return $candidate->fresh();
            }
        }

        return null;
    }

    /**
     * Allots the next single open segment task linked to a Live Project (or any open audio task
     * if the project is an Audio Transcription project) to the applying/claiming user.
     */
    public static function assignOpenTasksForProject(Project $project, User $user): int
    {
        return static::assignNextOpenTask($user, $project) ? 1 : 0;
    }
}
