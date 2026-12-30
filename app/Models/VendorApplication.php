<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorApplication extends Model
{
    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'experience',
        'team_size',
        'skills',
        'message',
        'status',
        'admin_note',
        'assigned_project_id',
        'upi_id',
        'bank_account',
        'ifsc_code',
        'account_holder_name',
        'bank_name',
    ];

    public function assignedProject()
    {
        return $this->belongsTo(Project::class, 'assigned_project_id');
    }
}
