<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GapAudit extends Model
{
    protected $fillable = [
        'prompt',
        'diagnosis',
        'recommended_service',
    ];
}
