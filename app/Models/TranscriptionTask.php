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
}
