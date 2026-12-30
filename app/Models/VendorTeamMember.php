<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorTeamMember extends Model
{
    protected $fillable = [
        'vendor_user_id',
        'name',
        'phone',
        'email',
        'role',
        'skills',
        'upi_id',
        'bank_account',
        'ifsc_code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_user_id');
    }

    public function workEntries()
    {
        return $this->hasMany(VendorWorkEntry::class, 'vendor_team_member_id');
    }
}
