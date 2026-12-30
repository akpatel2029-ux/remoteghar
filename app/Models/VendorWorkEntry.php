<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorWorkEntry extends Model
{
    protected $fillable = [
        'vendor_user_id',
        'vendor_team_member_id',
        'project_id',
        'worker_name',
        'worker_upi',
        'work_title',
        'work_data',
        'work_date',
        'amount',
        'payment_status',
        'utr_ref',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_user_id');
    }

    public function teamMember()
    {
        return $this->belongsTo(VendorTeamMember::class, 'vendor_team_member_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
