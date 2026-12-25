<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'task_id',
        'title',
        'instructions',
        'status',
        'submission_text',
        'submission_url',
        'qa_score',
        'reviewer_notes',
        'payout_amount',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'payout_amount' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function upcomingTask()
    {
        return $this->belongsTo(UpcomingTask::class, 'task_id');
    }
}
