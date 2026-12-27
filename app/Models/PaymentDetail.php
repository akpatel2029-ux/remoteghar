<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'upi_id',
        'bank_account',
        'ifsc_code',
        'project_name',
        'notes',
        'status',
        'admin_note',
    ];
}
