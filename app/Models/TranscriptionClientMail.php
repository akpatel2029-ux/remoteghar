<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranscriptionClientMail extends Model
{
    protected $fillable = [
        'client_email',
        'client_name',
        'subject',
        'message',
        'job_ids_json',
        'audio_ids_text',
        'audio_links_json',
        'json_filenames',
        'status',
        'driver',
        'error_message',
        'sent_by_user_id',
        'sent_at',
    ];

    protected $casts = [
        'job_ids_json' => 'array',
        'audio_links_json' => 'array',
        'sent_at' => 'datetime',
    ];

    public function sentBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by_user_id');
    }
}
