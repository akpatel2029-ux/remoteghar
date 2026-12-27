<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'city',
        'source',
        'assigned_to',
        'status',
        'notes',
        'call_count',
        'last_called_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'call_count' => 'integer',
            'last_called_at' => 'datetime',
        ];
    }
}
