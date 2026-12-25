<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\Feedback;
use App\Models\Payout;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\TeamMember;
use App\Models\UpcomingTask;
use App\Models\User;
use App\Models\VendorApplication;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetSyncService
{
    public const DEFAULT_WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycby63W_171UP7dZbxrgCsqLHpZuJT9vFvE8HpsP1-3rVJmeBLQ0z4L7bO9YcnMAR8dgo/exec';

    public static function getWebhookUrl(): ?string
    {
        $url = SiteSetting::getValue('google_sheet_webhook_url');
        $url = $url ? trim($url) : '';
        return $url !== '' ? $url : self::DEFAULT_WEBHOOK_URL;
    }

    public static function syncFullDatabase(): array
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return ['ok' => false, 'message' => 'Google Sheet Web App URL is not configured yet in Settings.'];
        }

        $data = [
            'Users' => User::orderBy('id')->get()->map(fn ($u) => [
                $u->id,
                $u->name,
                $u->email,
                $u->password,
                $u->is_admin ? 'Yes' : 'No',
                $u->role ?? 'trainer',
                $u->phone ?? '',
                $u->city ?? '',
                $u->languages ?? '',
                $u->skills ?? '',
                $u->tier ?? 'Bronze',
                $u->certification_level ?? 0,
                $u->upi_id ?? '',
                $u->is_verified ? 'Yes' : 'No',
                optional($u->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Projects' => Project::orderBy('id')->get()->map(fn ($p) => [
                $p->id,
                $p->title,
                $p->category,
                $p->language,
                $p->service_type,
                $p->task_rate,
                $p->status,
                optional($p->start_date)->format('Y-m-d'),
                optional($p->end_date)->format('Y-m-d'),
                optional($p->deadline)->format('Y-m-d'),
                $p->whatsapp_group_link,
                $p->community_name,
                $p->positions_info,
                $p->description,
                optional($p->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'UpcomingTasks' => UpcomingTask::orderBy('id')->get()->map(fn ($t) => [
                $t->id,
                $t->project_id,
                $t->title,
                optional($t->due_date)->format('Y-m-d'),
                $t->priority,
                $t->status,
                $t->description,
                optional($t->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'TeamMembers' => TeamMember::orderBy('id')->get()->map(fn ($m) => [
                $m->id,
                $m->name,
                $m->role,
                $m->type,
                $m->image,
                $m->bio,
                $m->sort_order,
                $m->is_active ? 'Yes' : 'No',
                optional($m->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'VendorApplications' => VendorApplication::orderBy('id')->get()->map(fn ($v) => [
                $v->id,
                $v->name,
                $v->email,
                $v->whatsapp,
                $v->experience,
                $v->team_size,
                $v->skills,
                $v->message,
                $v->status,
                $v->admin_note,
                optional($v->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Queries' => Query::orderBy('id')->get()->map(fn ($q) => [
                $q->id,
                $q->name,
                $q->persona_type ?? 'general',
                $q->contact,
                $q->project_name,
                $q->question,
                $q->admin_answer,
                $q->status,
                $q->is_public ? 'Yes' : 'No',
                optional($q->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Certifications' => Certification::orderBy('id')->get()->map(fn ($c) => [
                $c->id,
                $c->user_id,
                $c->applicant_name ?? '',
                $c->applicant_email ?? '',
                $c->level,
                $c->language,
                $c->project_name ?? '',
                $c->score,
                $c->status,
                $c->certificate_code ?? '',
                optional($c->issued_at)->toDateTimeString(),
                optional($c->created_at)->toDateTimeString(),
            ])->values()->all(),

            'TaskAssignments' => TaskAssignment::orderBy('id')->get()->map(fn ($a) => [
                $a->id,
                $a->user_id,
                $a->project_id,
                $a->task_id ?? '',
                $a->title,
                $a->instructions ?? '',
                $a->status,
                $a->submission_text ?? '',
                $a->submission_url ?? '',
                $a->qa_score ?? '',
                $a->reviewer_notes ?? '',
                $a->payout_amount,
                optional($a->submitted_at)->toDateTimeString(),
                optional($a->reviewed_at)->toDateTimeString(),
                optional($a->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Payouts' => Payout::orderBy('id')->get()->map(fn ($p) => [
                $p->id,
                $p->user_id,
                $p->amount,
                $p->method,
                $p->reference_no ?? '',
                $p->status,
                $p->notes ?? '',
                optional($p->paid_at)->toDateTimeString(),
                optional($p->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Feedbacks' => Feedback::orderBy('id')->get()->map(fn ($f) => [
                $f->id,
                $f->name,
                $f->role,
                $f->rating,
                $f->message,
                $f->is_approved ? 'Yes' : 'No',
                optional($f->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Subscribers' => Subscriber::orderBy('id')->get()->map(fn ($s) => [
                $s->id,
                $s->email,
                $s->mobile,
                optional($s->created_at)->toDateTimeString(),
            ])->values()->all(),

            'SiteSettings' => SiteSetting::orderBy('id')->get()->map(fn ($s) => [
                $s->key,
                $s->value,
                optional($s->updated_at)->toDateTimeString(),
            ])->values()->all(),
        ];

        try {
            $response = Http::timeout(15)->post($url, [
                'action' => 'full_sync',
                'data' => $data,
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['status'] ?? '') === 'ok') {
                    return ['ok' => true, 'message' => 'All 12 database tables synced to Google Sheet successfully!'];
                }
                if (str_contains($response->body(), 'accounts.google.com')) {
                    return ['ok' => false, 'message' => 'Google Apps Script requires login. Set Web App access to "Anyone".'];
                }
                return ['ok' => false, 'message' => 'Unexpected response from Google Apps Script.'];
            }

            if ($response->status() === 401) {
                return ['ok' => false, 'message' => 'HTTP 401 Unauthorized: In Google Apps Script -> Deploy -> Manage deployments -> Edit -> set "Execute as: Me" and "Who has access: Anyone" (not "Only myself" or "Anyone with Google account").'];
            }

            return ['ok' => false, 'message' => 'Google Sheet responded with HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            Log::warning('Google Sheet full sync failed: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Sync failed: ' . $e->getMessage()];
        }
    }

    public static function restoreFromGoogleSheet(): array
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return ['ok' => false, 'message' => 'Google Sheet Web App URL is not configured.'];
        }

        try {
            $response = Http::timeout(20)->post($url, ['action' => 'restore_all']);
            if (!$response->successful()) {
                return ['ok' => false, 'message' => 'Restore failed with HTTP ' . $response->status()];
            }

            $json = $response->json();
            if (!is_array($json) || ($json['status'] ?? '') !== 'ok' || !is_array($json['data'] ?? null)) {
                return ['ok' => false, 'message' => 'Invalid restore payload from Google Sheet.'];
            }

            $d = $json['data'];

            foreach ($d['Users'] ?? [] as $row) {
                if (empty($row[2])) continue;
                User::updateOrCreate(
                    ['email' => $row[2]],
                    [
                        'name' => $row[1] ?: 'User',
                        'password' => !empty($row[3]) ? $row[3] : bcrypt('1234567'),
                        'is_admin' => ($row[4] ?? '') === 'Yes',
                        'role' => $row[5] ?: 'trainer',
                        'phone' => $row[6] ?: null,
                        'city' => $row[7] ?: null,
                        'languages' => $row[8] ?: null,
                        'skills' => $row[9] ?: null,
                        'tier' => $row[10] ?: 'Bronze',
                        'certification_level' => (int) ($row[11] ?: 0),
                        'upi_id' => $row[12] ?: null,
                        'is_verified' => ($row[13] ?? '') === 'Yes',
                    ]
                );
            }

            foreach ($d['Projects'] ?? [] as $row) {
                if (empty($row[1])) continue;
                Project::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'title' => $row[1],
                        'category' => $row[2] ?: 'AI Operations',
                        'language' => $row[3] ?: 'Hindi',
                        'service_type' => $row[4] ?: 'AI Data & Training',
                        'task_rate' => (float) ($row[5] ?: 50),
                        'status' => in_array($row[6] ?? '', ['available', 'upcoming', 'in_progress', 'completed']) ? $row[6] : 'available',
                        'start_date' => !empty($row[7]) ? substr((string) $row[7], 0, 10) : date('Y-m-d'),
                        'end_date' => !empty($row[8]) ? substr((string) $row[8], 0, 10) : date('Y-m-d', strtotime('+30 days')),
                        'deadline' => !empty($row[9]) ? substr((string) $row[9], 0, 10) : date('Y-m-d', strtotime('+25 days')),
                        'whatsapp_group_link' => $row[10] ?: null,
                        'community_name' => $row[11] ?: null,
                        'positions_info' => $row[12] ?: null,
                        'description' => $row[13] ?: '',
                    ]
                );
            }

            foreach ($d['TeamMembers'] ?? [] as $row) {
                if (empty($row[1])) continue;
                TeamMember::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'name' => $row[1],
                        'role' => $row[2] ?: 'Team Member',
                        'type' => in_array($row[3] ?? '', ['our_team', 'trusted_team']) ? $row[3] : 'our_team',
                        'image' => $row[4] ?: null,
                        'bio' => $row[5] ?: null,
                        'sort_order' => (int) ($row[6] ?: 0),
                        'is_active' => ($row[7] ?? 'Yes') === 'Yes',
                    ]
                );
            }

            foreach ($d['VendorApplications'] ?? [] as $row) {
                if (empty($row[2])) continue;
                VendorApplication::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'name' => $row[1] ?: 'Vendor',
                        'email' => $row[2],
                        'whatsapp' => $row[3] ?: '',
                        'experience' => $row[4] ?: 'Not specified',
                        'team_size' => $row[5] ?: '1',
                        'skills' => $row[6] ?: null,
                        'message' => $row[7] ?: null,
                        'status' => in_array($row[8] ?? '', ['pending', 'approved', 'rejected']) ? $row[8] : 'pending',
                        'admin_note' => $row[9] ?: null,
                    ]
                );
            }

            foreach ($d['Queries'] ?? [] as $row) {
                if (empty($row[5])) continue;
                Query::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'name' => $row[1] ?: 'User',
                        'persona_type' => $row[2] ?: 'general',
                        'contact' => $row[3] ?: '',
                        'project_name' => $row[4] ?: null,
                        'question' => $row[5],
                        'admin_answer' => $row[6] ?: null,
                        'status' => in_array($row[7] ?? '', ['pending', 'answered', 'resolved']) ? $row[7] : 'pending',
                        'is_public' => ($row[8] ?? 'Yes') === 'Yes',
                    ]
                );
            }

            foreach ($d['Certifications'] ?? [] as $row) {
                if (empty($row[1]) && empty($row[3])) continue;
                $userId = (int) ($row[1] ?: 0);
                if (!$userId || !User::find($userId)) {
                    $u = User::where('email', $row[3] ?? '')->first();
                    $userId = $u ? $u->id : (User::first()?->id ?? 1);
                }
                Certification::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'user_id' => $userId,
                        'applicant_name' => $row[2] ?: null,
                        'applicant_email' => $row[3] ?: null,
                        'level' => (int) ($row[4] ?: 1),
                        'language' => $row[5] ?: 'General',
                        'project_name' => $row[6] ?: null,
                        'score' => (int) ($row[7] ?: 100),
                        'status' => in_array($row[8] ?? '', ['pending', 'passed', 'failed']) ? $row[8] : 'pending',
                        'certificate_code' => $row[9] ?: null,
                        'issued_at' => !empty($row[10]) ? $row[10] : null,
                    ]
                );
            }

            foreach ($d['Subscribers'] ?? [] as $row) {
                if (empty($row[1])) continue;
                Subscriber::firstOrCreate(
                    ['email' => $row[1]],
                    ['mobile' => $row[2] ?: 'N/A']
                );
            }

            return ['ok' => true, 'message' => 'Database restored from Google Sheet successfully!'];
        } catch (\Throwable $e) {
            Log::warning('Google Sheet restore failed: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Restore failed: ' . $e->getMessage()];
        }
    }

    public static function appendRow(string $sheet, array $row): void
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return;
        }

        try {
            Http::timeout(12)->post($url, [
                'action' => 'append_row',
                'sheet' => $sheet,
                'row' => $row,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Google Sheet append failed: ' . $e->getMessage());
        }
    }

    public static function sendEmail(
        string $to,
        string $subject,
        string $htmlBody,
        ?string $attachmentName = null,
        ?string $attachmentHtml = null
    ): bool {
        $url = self::getWebhookUrl();
        if (!$url) {
            return false;
        }

        try {
            $payload = [
                'action' => 'send_email',
                'senderName' => 'Remote Ghar AI',
                'to' => $to,
                'subject' => $subject,
                'htmlBody' => $htmlBody,
            ];
            if ($attachmentName && $attachmentHtml) {
                $payload['attachmentName'] = $attachmentName;
                $payload['attachmentHtml'] = $attachmentHtml;
            }
            $res = Http::timeout(10)->post($url, $payload);
            return $res->successful() && ($res->json('status') === 'ok');
        } catch (\Throwable $e) {
            Log::warning('Google Apps Script email failed: ' . $e->getMessage());
            return false;
        }
    }
}
