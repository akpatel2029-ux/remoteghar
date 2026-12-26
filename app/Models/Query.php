<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Query extends Model
{
    protected $fillable = [
        'ticket_id',
        'name',
        'persona_type',
        'company',
        'service_interest',
        'contact',
        'project_name',
        'question',
        'admin_answer',
        'status',
        'is_public',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    public static function generateTicketId(): string
    {
        return 'RG-TKT-' . date('ymd') . '-' . strtoupper(Str::random(4));
    }

    public function extractEmail(): ?string
    {
        $raw = trim((string) $this->contact);
        if ($raw === '') {
            return null;
        }
        if (filter_var($raw, FILTER_VALIDATE_EMAIL)) {
            return strtolower($raw);
        }
        if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $raw, $m)) {
            return strtolower($m[0]);
        }
        return null;
    }
}
