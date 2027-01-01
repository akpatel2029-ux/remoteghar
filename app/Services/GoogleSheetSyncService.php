<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Certification;
use App\Models\Feedback;
use App\Models\GapAudit;
use App\Models\Lead;
use App\Models\MailLog;
use App\Models\PaymentDetail;
use App\Models\Payout;
use App\Models\PlatformNotification;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\TeamMember;
use App\Models\TranscriptionClientMail;
use App\Models\TranscriptionJob;
use App\Models\TranscriptionTask;
use App\Models\UpcomingTask;
use App\Models\User;
use App\Models\VendorApplication;
use App\Models\VendorTeamMember;
use App\Models\VendorWorkEntry;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetSyncService
{
    public const DEFAULT_WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycbyQxSQog07bOzTgmdwmrwXQQYrlW0LqZtDpVn97qcAhvxCfqgi2vaUXHa3CEYmloN1p/exec';
    public const LEGACY_WEBHOOK_URL = 'https://script.google.com/macros/s/AKfycby63W_171UP7dZbxrgCsqLHpZuJT9vFvE8HpsP1-3rVJmeBLQ0z4L7bO9YcnMAR8dgo/exec';
    public const DEFAULT_SPREADSHEET_ID = '1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ';

    public static function getWebhookUrl(): ?string
    {
        $url = SiteSetting::getValue('google_sheet_webhook_url');
        $url = $url ? trim($url) : '';
        if ($url !== '' && $url !== self::LEGACY_WEBHOOK_URL) {
            return $url;
        }
        $envUrl = trim((string) env('GOOGLE_SHEET_WEBHOOK_URL', ''));
        return $envUrl !== '' ? $envUrl : self::DEFAULT_WEBHOOK_URL;
    }

    public static function getSpreadsheetUrl(): string
    {
        return 'https://docs.google.com/spreadsheets/d/' . self::DEFAULT_SPREADSHEET_ID . '/edit';
    }

    /**
     * Automatically pull from Google Sheet only if the local DB is empty/fresh
     * (e.g. after a container restart), so local updates/deletes are never overwritten.
     */
    public static function ensureAutoSynced(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        if (Project::count() > 0 && User::count() > 2) {
            return;
        }

        if (Cache::has('rg_sheet_auto_pull_lock')) {
            return;
        }

        Cache::put('rg_sheet_auto_pull_lock', true, now()->addSeconds(120));

        try {
            self::restoreFromGoogleSheet(8);
        } catch (\Throwable $e) {
            Log::debug('Auto sheet pull skipped: ' . $e->getMessage());
        }
    }

    public static function syncFullDatabase(): array
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return ['ok' => false, 'message' => 'Google Sheet Web App URL is not configured yet in Settings.'];
        }

        $data = [
            'Users' => User::orderBy('id')->get()->map(fn ($u) => self::formatUserRow($u))->values()->all(),
            'Projects' => Project::orderBy('id')->get()->map(fn ($p) => self::formatProjectRow($p))->values()->all(),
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
            'TeamMembers' => TeamMember::orderBy('id')->get()->map(fn ($m) => self::formatTeamMemberRow($m))->values()->all(),
            'VendorApplications' => VendorApplication::orderBy('id')->get()->map(fn ($v) => self::formatVendorRow($v))->values()->all(),
            'Queries' => Query::orderBy('id')->get()->map(fn ($q) => self::formatQueryRow($q))->values()->all(),
            'Certifications' => Certification::orderBy('id')->get()->map(fn ($c) => self::formatCertificationRow($c))->values()->all(),
            'TaskAssignments' => TaskAssignment::orderBy('id')->get()->map(fn ($a) => self::formatAssignmentRow($a))->values()->all(),
            'Payouts' => Payout::orderBy('id')->get()->map(fn ($p) => self::formatPayoutRow($p))->values()->all(),
            'Feedbacks' => Feedback::orderBy('id')->get()->map(fn ($f) => self::formatFeedbackRow($f))->values()->all(),
            'Subscribers' => Subscriber::orderBy('id')->get()->map(fn ($s) => [
                $s->id,
                $s->email,
                $s->mobile,
                optional($s->created_at)->toDateTimeString(),
            ])->values()->all(),
            'BlogPosts' => BlogPost::orderBy('id')->get()->map(fn ($b) => [
                $b->id,
                $b->slug,
                $b->title,
                $b->category,
                $b->language_tag,
                $b->excerpt,
                $b->content,
                $b->author,
                $b->read_time,
                $b->is_published ? 'Yes' : 'No',
                optional($b->published_at)->toDateTimeString(),
                optional($b->created_at)->toDateTimeString(),
            ])->values()->all(),
            'GapAudits' => GapAudit::orderBy('id')->get()->map(fn ($g) => [
                $g->id,
                $g->prompt,
                $g->diagnosis,
                $g->recommended_service,
                optional($g->created_at)->toDateTimeString(),
            ])->values()->all(),
            'PlatformNotifications' => PlatformNotification::orderBy('id')->get()->map(fn ($n) => [
                $n->id,
                $n->user_id ?? '',
                $n->title,
                $n->message,
                $n->type,
                $n->is_read ? 'Yes' : 'No',
                optional($n->created_at)->toDateTimeString(),
            ])->values()->all(),
            'SiteSettings' => SiteSetting::orderBy('id')->get()->map(fn ($s) => [
                $s->key,
                $s->value,
                optional($s->updated_at)->toDateTimeString(),
            ])->values()->all(),
            'Leads' => Lead::orderBy('id')->get()->map(fn ($l) => self::formatLeadRow($l))->values()->all(),
            'MailLogs' => MailLog::orderBy('id')->get()->map(fn ($m) => self::formatMailLogRow($m))->values()->all(),
            'PaymentDetails' => PaymentDetail::orderBy('id')->get()->map(fn ($p) => self::formatPaymentDetailRow($p))->values()->all(),
            'VendorTeamMembers' => VendorTeamMember::orderBy('id')->get()->map(fn ($m) => self::formatVendorTeamMemberRow($m))->values()->all(),
            'VendorWorkEntries' => VendorWorkEntry::orderBy('id')->get()->map(fn ($w) => self::formatVendorWorkEntryRow($w))->values()->all(),
            'TranscriptionJobs' => TranscriptionJob::orderBy('id')->get()->map(fn ($t) => [
                $t->id,
                $t->audio_id,
                $t->original_filename,
                $t->language,
                $t->language_code,
                $t->duration,
                $t->status,
                $t->provider,
                $t->result_json ? json_encode($t->result_json, JSON_UNESCAPED_UNICODE) : '',
                $t->error_message,
                optional($t->created_at)->toDateTimeString(),
            ])->values()->all(),
            'TranscriptionTasks' => TranscriptionTask::orderBy('id')->get()->map(fn ($tk) => [
                $tk->id,
                $tk->transcription_job_id,
                $tk->segment_id,
                $tk->start,
                $tk->end,
                $tk->duration_seconds,
                $tk->speaker_id,
                $tk->original_text,
                $tk->corrected_text,
                $tk->hourly_rate,
                $tk->earned_amount,
                $tk->assigned_user_id,
                $tk->share_token,
                $tk->status,
                optional($tk->submitted_at)->toDateTimeString(),
                optional($tk->reviewed_at)->toDateTimeString(),
                optional($tk->created_at)->toDateTimeString(),
            ])->values()->all(),
            'TranscriptionClientMails' => TranscriptionClientMail::orderBy('id')->get()->map(fn ($cm) => self::formatTranscriptionClientMailRow($cm))->values()->all(),
        ];

        try {
            $response = Http::timeout(15)->post($url, [
                'action' => 'full_sync',
                'data' => $data,
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['status'] ?? '') === 'ok') {
                    return ['ok' => true, 'message' => 'All 20 database tables synced to Google Sheet successfully!'];
                }
                if (str_contains($response->body(), 'accounts.google.com')) {
                    return ['ok' => false, 'message' => 'Google Apps Script requires login. Set Web App access to "Anyone".'];
                }
                return ['ok' => false, 'message' => 'Unexpected response from Google Apps Script.'];
            }

            if ($response->status() === 401) {
                return ['ok' => false, 'message' => 'HTTP 401 Unauthorized: In Google Apps Script -> Deploy -> Manage deployments -> Edit -> set "Execute as: Me" and "Who has access: Anyone".'];
            }

            return ['ok' => false, 'message' => 'Google Sheet responded with HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            Log::warning('Google Sheet full sync failed: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Sync failed: ' . $e->getMessage()];
        }
    }

    public static function restoreFromGoogleSheet(int $timeoutSeconds = 12): array
    {
        $url = self::getWebhookUrl();
        $data = null;
        $source = 'Apps Script';

        if ($url) {
            try {
                $response = Http::timeout($timeoutSeconds)->post($url, ['action' => 'restore_all']);
                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json) && ($json['status'] ?? '') === 'ok' && is_array($json['data'] ?? null)) {
                        $data = $json['data'];
                    }
                } else {
                    Log::warning('Apps Script restore_all returned HTTP ' . $response->status() . '; falling back to Google Sheet CSV.');
                }
            } catch (\Throwable $e) {
                Log::warning('Apps Script restore_all failed: ' . $e->getMessage() . '; falling back to Google Sheet CSV.');
            }
        }

        if ($data === null) {
            $source = 'Google Sheet CSV';
            $data = self::fetchAllTabsFromPublicCsv($timeoutSeconds);
            if ($data === null) {
                return ['ok' => false, 'message' => 'Restore failed: Apps Script and public Google Sheet CSV fallback could not be reached.'];
            }
        }

        try {
            $restoredCounts = self::applyRestoredData($data);
            $totalRows = array_sum($restoredCounts);
            if ($totalRows === 0) {
                // Sheet is empty while local DB has seeded/created data: auto-push so Sheet stays populated without manual Sync
                if (Project::count() > 0 || User::count() > 0) {
                    $push = self::syncFullDatabase();
                    if ($push['ok']) {
                        return ['ok' => true, 'message' => "Google Sheet was empty; auto-synced local database to {$source}!"];
                    }
                }
                return ['ok' => true, 'message' => "Connected to {$source}, but all sheets are currently empty (0 rows)."];
            }
            return ['ok' => true, 'message' => "Database restored {$totalRows} records from {$source} successfully!"];
        } catch (\Throwable $e) {
            Log::warning('Google Sheet restore failed: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Restore failed: ' . $e->getMessage()];
        }
    }

    private static function fetchAllTabsFromPublicCsv(int $timeoutSeconds = 6): ?array
    {
        $tabs = [
            'Users', 'Projects', 'UpcomingTasks', 'TeamMembers',
            'VendorApplications', 'Queries', 'Certifications',
            'TaskAssignments', 'Payouts', 'Feedbacks', 'Subscribers',
            'BlogPosts', 'GapAudits', 'PlatformNotifications', 'SiteSettings',
            'Leads', 'MailLogs', 'PaymentDetails',
            'VendorTeamMembers', 'VendorWorkEntries', 'TranscriptionJobs', 'TranscriptionTasks', 'TranscriptionClientMails',
        ];

        $data = [];
        $anySuccess = false;

        try {
            $responses = Http::pool(function (Pool $pool) use ($tabs, $timeoutSeconds) {
                $reqs = [];
                foreach ($tabs as $tab) {
                    $csvUrl = 'https://docs.google.com/spreadsheets/d/' . self::DEFAULT_SPREADSHEET_ID . '/gviz/tq?tqx=out:csv&sheet=' . urlencode($tab);
                    $reqs[$tab] = $pool->as($tab)->timeout($timeoutSeconds)->get($csvUrl);
                }
                return $reqs;
            });

            foreach ($tabs as $tab) {
                $res = $responses[$tab] ?? null;
                if (!$res || $res instanceof \Throwable || !$res->successful()) {
                    $data[$tab] = [];
                    continue;
                }

                $anySuccess = true;
                $lines = preg_split('/\r\n|\r|\n/', trim($res->body()));
                if (!$lines || count($lines) <= 1) {
                    $data[$tab] = [];
                    continue;
                }

                $rows = [];
                foreach (array_slice($lines, 1) as $line) {
                    if (trim($line) === '') {
                        continue;
                    }
                    $parsed = str_getcsv($line);
                    if (count(array_filter($parsed, fn ($v) => trim((string) $v) !== '')) === 0) {
                        continue;
                    }
                    $rows[] = $parsed;
                }
                $data[$tab] = $rows;
            }
        } catch (\Throwable $e) {
            Log::warning('Pooled CSV fetch failed: ' . $e->getMessage());
            return null;
        }

        return $anySuccess ? $data : null;
    }

    private static function applyRestoredData(array $d): array
    {
        $counts = [];

        $counts['Users'] = 0;
        foreach ($d['Users'] ?? [] as $row) {
            if (empty($row[2])) continue;
            $hasBioCol = count($row) >= 16;
            User::updateOrCreate(
                ['email' => strtolower(trim((string) $row[2]))],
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
                    'bio' => $hasBioCol ? ($row[13] ?: null) : null,
                    'is_verified' => ($hasBioCol ? ($row[14] ?? '') : ($row[13] ?? '')) === 'Yes',
                ]
            );
            $counts['Users']++;
        }

        $counts['Projects'] = 0;
        foreach ($d['Projects'] ?? [] as $row) {
            if (empty($row[1])) continue;
            $hasFeaturedCol = count($row) >= 16;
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
                    'is_featured' => $hasFeaturedCol ? (($row[13] ?? '') === 'Yes') : false,
                    'description' => ($hasFeaturedCol ? ($row[14] ?? '') : ($row[13] ?? '')) ?: '',
                ]
            );
            $counts['Projects']++;
        }

        $counts['UpcomingTasks'] = 0;
        foreach ($d['UpcomingTasks'] ?? [] as $row) {
            if (empty($row[2])) continue;
            UpcomingTask::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'project_id' => !empty($row[1]) ? (int) $row[1] : null,
                    'title' => $row[2],
                    'due_date' => !empty($row[3]) ? substr((string) $row[3], 0, 10) : date('Y-m-d', strtotime('+7 days')),
                    'priority' => $row[4] ?: 'medium',
                    'status' => $row[5] ?: 'upcoming',
                    'description' => $row[6] ?: null,
                ]
            );
            $counts['UpcomingTasks']++;
        }

        $counts['TeamMembers'] = 0;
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
            $counts['TeamMembers']++;
        }

        $counts['VendorApplications'] = 0;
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
            $counts['VendorApplications']++;
        }

        $counts['Queries'] = 0;
        foreach ($d['Queries'] ?? [] as $row) {
            // Support both new 14-column schema (with Ticket ID) and legacy 10-column schema
            $isNewSchema = count($row) >= 13;
            $question = $isNewSchema ? ($row[8] ?? '') : ($row[5] ?? '');
            if (empty($question)) continue;

            if ($isNewSchema) {
                Query::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'ticket_id' => $row[1] ?: ('RG-TKT-' . str_pad((string) $row[0], 5, '0', STR_PAD_LEFT)),
                        'name' => $row[2] ?: 'User',
                        'persona_type' => $row[3] ?: 'general',
                        'company' => $row[4] ?: null,
                        'service_interest' => $row[5] ?: null,
                        'contact' => $row[6] ?: '',
                        'project_name' => $row[7] ?: null,
                        'question' => $question,
                        'admin_answer' => $row[9] ?: null,
                        'status' => in_array($row[10] ?? '', ['pending', 'answered', 'resolved']) ? $row[10] : 'pending',
                        'is_public' => ($row[11] ?? 'Yes') === 'Yes',
                        'resolved_at' => !empty($row[12]) ? $row[12] : null,
                    ]
                );
            } else {
                Query::updateOrCreate(
                    ['id' => (int) $row[0]],
                    [
                        'ticket_id' => 'RG-TKT-' . str_pad((string) $row[0], 5, '0', STR_PAD_LEFT),
                        'name' => $row[1] ?: 'User',
                        'persona_type' => $row[2] ?: 'general',
                        'contact' => $row[3] ?: '',
                        'project_name' => $row[4] ?: null,
                        'question' => $question,
                        'admin_answer' => $row[6] ?: null,
                        'status' => in_array($row[7] ?? '', ['pending', 'answered', 'resolved']) ? $row[7] : 'pending',
                        'is_public' => ($row[8] ?? 'Yes') === 'Yes',
                    ]
                );
            }
            $counts['Queries']++;
        }

        $counts['Certifications'] = 0;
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
            $counts['Certifications']++;
        }

        $counts['TaskAssignments'] = 0;
        foreach ($d['TaskAssignments'] ?? [] as $row) {
            if (empty($row[4])) continue;
            $userId = (int) ($row[1] ?: 0);
            $projectId = (int) ($row[2] ?: 0);
            if (!$userId || !User::find($userId) || !$projectId || !Project::find($projectId)) continue;
            TaskAssignment::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'user_id' => $userId,
                    'project_id' => $projectId,
                    'task_id' => !empty($row[3]) ? (int) $row[3] : null,
                    'title' => $row[4],
                    'instructions' => $row[5] ?: null,
                    'status' => $row[6] ?: 'assigned',
                    'submission_text' => $row[7] ?: null,
                    'submission_url' => $row[8] ?: null,
                    'qa_score' => $row[9] !== '' ? (int) $row[9] : null,
                    'reviewer_notes' => $row[10] ?: null,
                    'payout_amount' => (float) ($row[11] ?: 0),
                    'submitted_at' => !empty($row[12]) ? $row[12] : null,
                    'reviewed_at' => !empty($row[13]) ? $row[13] : null,
                ]
            );
            $counts['TaskAssignments']++;
        }

        $counts['Payouts'] = 0;
        foreach ($d['Payouts'] ?? [] as $row) {
            $userId = (int) ($row[1] ?: 0);
            if (!$userId || !User::find($userId)) continue;
            Payout::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'user_id' => $userId,
                    'amount' => (float) ($row[2] ?: 0),
                    'method' => $row[3] ?: 'UPI',
                    'reference_no' => $row[4] ?: null,
                    'status' => $row[5] ?: 'pending',
                    'notes' => $row[6] ?: null,
                    'paid_at' => !empty($row[7]) ? $row[7] : null,
                ]
            );
            $counts['Payouts']++;
        }

        $counts['Feedbacks'] = 0;
        foreach ($d['Feedbacks'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[4])) continue;
            Feedback::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'name' => $row[1],
                    'role' => $row[2] ?: 'AI Trainer',
                    'rating' => (int) ($row[3] ?: 5),
                    'message' => $row[4],
                    'is_approved' => ($row[5] ?? 'Yes') === 'Yes',
                ]
            );
            $counts['Feedbacks']++;
        }

        $counts['Subscribers'] = 0;
        foreach ($d['Subscribers'] ?? [] as $row) {
            if (empty($row[1])) continue;
            Subscriber::firstOrCreate(
                ['email' => $row[1]],
                ['mobile' => $row[2] ?: 'N/A']
            );
            $counts['Subscribers']++;
        }

        $counts['BlogPosts'] = 0;
        foreach ($d['BlogPosts'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[2])) continue;
            BlogPost::updateOrCreate(
                ['slug' => $row[1]],
                [
                    'title' => $row[2],
                    'category' => $row[3] ?: 'AI OPERATIONS',
                    'language_tag' => $row[4] ?: 'EN',
                    'excerpt' => $row[5] ?: '',
                    'content' => $row[6] ?: '',
                    'author' => $row[7] ?: 'Remote Ghar Research',
                    'read_time' => $row[8] ?: '5 min read',
                    'is_published' => ($row[9] ?? 'Yes') === 'Yes',
                    'published_at' => !empty($row[10]) ? $row[10] : now(),
                ]
            );
            $counts['BlogPosts']++;
        }

        $counts['GapAudits'] = 0;
        foreach ($d['GapAudits'] ?? [] as $row) {
            if (empty($row[1])) continue;
            GapAudit::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'prompt' => $row[1],
                    'diagnosis' => $row[2] ?: '',
                    'recommended_service' => $row[3] ?: 'AI Model Training & RLHF',
                ]
            );
            $counts['GapAudits']++;
        }

        $counts['PlatformNotifications'] = 0;
        foreach ($d['PlatformNotifications'] ?? [] as $row) {
            if (empty($row[2])) continue;
            $userId = !empty($row[1]) ? (int) $row[1] : null;
            if ($userId && !User::find($userId)) continue;
            PlatformNotification::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'user_id' => $userId,
                    'title' => $row[2],
                    'message' => $row[3] ?: '',
                    'type' => $row[4] ?: 'info',
                    'is_read' => ($row[5] ?? 'No') === 'Yes',
                ]
            );
            $counts['PlatformNotifications']++;
        }

        $counts['SiteSettings'] = 0;
        foreach ($d['SiteSettings'] ?? [] as $row) {
            if (empty($row[0])) continue;
            SiteSetting::updateOrCreate(
                ['key' => $row[0]],
                ['value' => $row[1] ?? '']
            );
            $counts['SiteSettings']++;
        }

        $counts['Leads'] = 0;
        foreach ($d['Leads'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[2])) continue;
            Lead::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'name' => $row[1],
                    'phone' => $row[2],
                    'email' => $row[3] ?: null,
                    'city' => $row[4] ?: null,
                    'source' => $row[5] ?: 'Admin',
                    'assigned_to' => $row[6] ?: null,
                    'status' => $row[7] ?: 'new',
                    'notes' => $row[8] ?: null,
                    'call_count' => (int) ($row[9] ?: 0),
                    'last_called_at' => !empty($row[10]) ? $row[10] : null,
                    'created_by' => $row[11] ?: null,
                ]
            );
            $counts['Leads']++;
        }

        $counts['MailLogs'] = 0;
        foreach ($d['MailLogs'] ?? [] as $row) {
            if (empty($row[1])) continue;
            MailLog::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'to_email' => $row[1],
                    'subject' => $row[2] ?: '',
                    'type' => $row[3] ?: 'general',
                    'driver' => $row[4] ?: 'smtp',
                    'status' => $row[5] ?: 'passed',
                    'error_message' => $row[6] ?: null,
                ]
            );
            $counts['MailLogs']++;
        }

        $counts['PaymentDetails'] = 0;
        foreach ($d['PaymentDetails'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[2])) continue;
            PaymentDetail::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'name' => $row[1],
                    'email' => $row[2],
                    'whatsapp' => $row[3] ?: '',
                    'upi_id' => $row[4] ?: '',
                    'bank_account' => $row[5] ?: null,
                    'ifsc_code' => $row[6] ?: null,
                    'project_name' => $row[7] ?: null,
                    'notes' => $row[8] ?: null,
                    'status' => in_array($row[9] ?? '', ['pending', 'verified', 'partial', 'paid']) ? $row[9] : 'pending',
                    'admin_note' => $row[10] ?: null,
                ]
            );
            $counts['PaymentDetails']++;
        }

        $counts['VendorTeamMembers'] = 0;
        foreach ($d['VendorTeamMembers'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[2])) continue;
            VendorTeamMember::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'vendor_user_id' => (int) $row[1],
                    'name' => $row[2],
                    'phone' => $row[3] ?: null,
                    'email' => $row[4] ?: null,
                    'role' => $row[5] ?: null,
                    'skills' => $row[6] ?: null,
                    'upi_id' => $row[7] ?: null,
                    'bank_account' => $row[8] ?: null,
                    'ifsc_code' => $row[9] ?: null,
                    'is_active' => ($row[10] ?? 'Yes') === 'Yes',
                ]
            );
            $counts['VendorTeamMembers']++;
        }

        $counts['VendorWorkEntries'] = 0;
        foreach ($d['VendorWorkEntries'] ?? [] as $row) {
            if (empty($row[1]) || empty($row[4]) || empty($row[6])) continue;
            VendorWorkEntry::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'vendor_user_id' => (int) $row[1],
                    'vendor_team_member_id' => !empty($row[2]) ? (int) $row[2] : null,
                    'project_id' => !empty($row[3]) ? (int) $row[3] : null,
                    'worker_name' => $row[4],
                    'worker_upi' => $row[5] ?: null,
                    'work_title' => $row[6],
                    'work_data' => $row[7] ?: null,
                    'work_date' => !empty($row[8]) ? $row[8] : null,
                    'amount' => (float) ($row[9] ?: 0),
                    'payment_status' => in_array($row[10] ?? '', ['due', 'done', 'failed']) ? $row[10] : 'due',
                    'utr_ref' => $row[11] ?: null,
                    'paid_at' => !empty($row[12]) ? $row[12] : null,
                    'notes' => $row[13] ?: null,
                ]
            );
            $counts['VendorWorkEntries']++;
        }

        $counts['TranscriptionJobs'] = 0;
        foreach ($d['TranscriptionJobs'] ?? [] as $row) {
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }
            $decodedResult = !empty($row[8]) ? json_decode((string) $row[8], true) : null;
            $segments = (is_array($decodedResult) && isset($decodedResult[0]['segments'])) ? $decodedResult[0]['segments'] : null;
            $restoredStatus = in_array($row[6] ?? '', ['pending', 'processing', 'completed', 'failed']) ? $row[6] : 'completed';
            if ($restoredStatus === 'processing') {
                $restoredStatus = 'pending';
            }
            TranscriptionJob::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'audio_id' => $row[1],
                    'original_filename' => $row[2] ?: 'restored-audio',
                    'file_path' => 'transcriptions/' . ($row[1] ?: 'restored'),
                    'language' => $row[3] ?: 'English',
                    'language_code' => $row[4] ?: 'en-IN',
                    'duration' => is_numeric($row[5] ?? null) ? (float) $row[5] : null,
                    'status' => $restoredStatus,
                    'provider' => $row[7] ?: null,
                    'segments_json' => $segments,
                    'result_json' => is_array($decodedResult) ? $decodedResult : null,
                    'error_message' => $row[9] ?: null,
                ]
            );
            $counts['TranscriptionJobs']++;
        }

        $counts['TranscriptionTasks'] = 0;
        foreach ($d['TranscriptionTasks'] ?? [] as $row) {
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }
            if (!TranscriptionJob::where('id', (int) $row[1])->exists()) {
                continue;
            }
            TranscriptionTask::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'transcription_job_id' => (int) $row[1],
                    'segment_id' => (int) ($row[2] ?: 1),
                    'start' => (float) ($row[3] ?: 0),
                    'end' => (float) ($row[4] ?: 0),
                    'duration_seconds' => (float) ($row[5] ?: 0),
                    'speaker_id' => $row[6] ?: 'speaker_1',
                    'original_text' => $row[7] ?: '',
                    'corrected_text' => $row[8] ?: null,
                    'hourly_rate' => (float) ($row[9] ?: 300),
                    'earned_amount' => (float) ($row[10] ?: 0),
                    'assigned_user_id' => !empty($row[11]) ? (int) $row[11] : null,
                    'share_token' => $row[12] ?: null,
                    'status' => in_array($row[13] ?? '', ['open', 'assigned', 'submitted', 'approved', 'rejected']) ? $row[13] : 'open',
                    'submitted_at' => !empty($row[14]) ? $row[14] : null,
                    'reviewed_at' => !empty($row[15]) ? $row[15] : null,
                ]
            );
            $counts['TranscriptionTasks']++;
        }

        $counts['TranscriptionClientMails'] = 0;
        foreach ($d['TranscriptionClientMails'] ?? [] as $row) {
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }
            $jobIds = !empty($row[5]) ? json_decode((string) $row[5], true) : [];
            $audioLinks = !empty($row[7]) ? json_decode((string) $row[7], true) : [];
            TranscriptionClientMail::updateOrCreate(
                ['id' => (int) $row[0]],
                [
                    'client_email' => $row[1],
                    'client_name' => $row[2] ?: null,
                    'subject' => $row[3] ?: 'Transcription Delivery',
                    'message' => $row[4] ?: null,
                    'job_ids_json' => is_array($jobIds) ? $jobIds : [],
                    'audio_ids_text' => $row[6] ?: '',
                    'audio_links_json' => is_array($audioLinks) ? $audioLinks : [],
                    'json_filenames' => $row[8] ?: null,
                    'status' => in_array($row[9] ?? '', ['passed', 'failed']) ? $row[9] : 'passed',
                    'driver' => $row[10] ?: null,
                    'error_message' => $row[11] ?: null,
                    'sent_at' => !empty($row[12]) ? $row[12] : null,
                ]
            );
            $counts['TranscriptionClientMails']++;
        }

        return $counts;
    }

    public static function appendRow(string $sheet, array $row): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $url = self::getWebhookUrl();
        if (!$url) {
            return;
        }

        dispatch(function () use ($url, $sheet, $row) {
            try {
                Http::timeout(6)->post($url, [
                    'action' => 'append_row',
                    'sheet' => $sheet,
                    'row' => $row,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Google Sheet append failed: ' . $e->getMessage());
            }
        })->afterResponse();
    }

    public static function upsertRow(string $sheet, array $row): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $url = self::getWebhookUrl();
        if (!$url) {
            return;
        }

        dispatch(function () use ($url, $sheet, $row) {
            try {
                Http::timeout(6)->post($url, [
                    'action' => 'upsert_row',
                    'sheet' => $sheet,
                    'row' => $row,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Google Sheet upsert failed: ' . $e->getMessage());
            }
        })->afterResponse();
    }

    public static function deleteRow(string $sheet, int|string $id): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $url = self::getWebhookUrl();
        if (!$url) {
            return;
        }

        dispatch(function () use ($url, $sheet, $id) {
            try {
                Http::timeout(6)->post($url, [
                    'action' => 'delete_row',
                    'sheet' => $sheet,
                    'id' => $id,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Google Sheet delete failed: ' . $e->getMessage());
            }
        })->afterResponse();
    }

    public static function sendEmail(
        string $to,
        string $subject,
        string $htmlBody,
        ?string $attachmentName = null,
        ?string $attachmentContent = null,
        string $attachmentMime = 'text/html',
        array $extraAttachments = []
    ): bool {
        if (app()->runningUnitTests()) {
            return false;
        }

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
            if ($attachmentName && $attachmentContent) {
                $payload['attachmentName'] = $attachmentName;
                if ($attachmentMime === 'text/html') {
                    $payload['attachmentHtml'] = $attachmentContent;
                } else {
                    $payload['attachmentBase64'] = base64_encode($attachmentContent);
                    $payload['attachmentMimeType'] = $attachmentMime;
                }
            }
            if (!empty($extraAttachments)) {
                $payload['attachments'] = array_values(array_map(function ($att) {
                    return [
                        'name' => $att['name'] ?? 'attachment.json',
                        'base64' => base64_encode((string) ($att['content'] ?? '')),
                        'mimeType' => $att['mime'] ?? 'application/json',
                    ];
                }, $extraAttachments));
            }
            $res = Http::timeout(25)->post($url, $payload);
            if ($res->successful() && ($res->json('status') === 'ok')) {
                return true;
            }
            Log::warning('Google Apps Script email non-ok response: HTTP ' . $res->status() . ' ' . substr($res->body(), 0, 200));
            return false;
        } catch (\Throwable $e) {
            Log::warning('Google Apps Script email failed: ' . $e->getMessage());
            return false;
        }
    }

    // --- Row Formatters matching SHEET_SCHEMAS in Code.gs ---

    public static function formatUserRow(User $u): array
    {
        return [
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
            $u->bio ?? '',
            $u->is_verified ? 'Yes' : 'No',
            optional($u->created_at)->toDateTimeString(),
        ];
    }

    public static function formatProjectRow(Project $p): array
    {
        return [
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
            $p->whatsapp_group_link ?? '',
            $p->community_name ?? '',
            $p->positions_info ?? '',
            $p->is_featured ? 'Yes' : 'No',
            $p->description,
            optional($p->updated_at)->toDateTimeString(),
        ];
    }

    public static function formatTeamMemberRow(TeamMember $m): array
    {
        return [
            $m->id,
            $m->name,
            $m->role,
            $m->type,
            $m->image ?? '',
            $m->bio ?? '',
            $m->sort_order ?? 0,
            $m->is_active ? 'Yes' : 'No',
            optional($m->updated_at)->toDateTimeString(),
        ];
    }

    public static function formatVendorRow(VendorApplication $v): array
    {
        return [
            $v->id,
            $v->name,
            $v->email,
            $v->whatsapp,
            $v->experience,
            $v->team_size,
            $v->skills ?? '',
            $v->message ?? '',
            $v->status,
            $v->admin_note ?? '',
            optional($v->created_at)->toDateTimeString(),
        ];
    }

    public static function formatQueryRow(Query $q): array
    {
        return [
            $q->id,
            $q->ticket_id ?? '',
            $q->name,
            $q->persona_type ?? 'general',
            $q->company ?? '',
            $q->service_interest ?? '',
            $q->contact,
            $q->project_name ?? '',
            $q->question,
            $q->admin_answer ?? '',
            $q->status,
            $q->is_public ? 'Yes' : 'No',
            optional($q->resolved_at)->toDateTimeString(),
            optional($q->created_at)->toDateTimeString(),
        ];
    }

    public static function formatCertificationRow(Certification $c): array
    {
        return [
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
        ];
    }

    public static function formatAssignmentRow(TaskAssignment $a): array
    {
        return [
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
        ];
    }

    public static function formatPayoutRow(Payout $p): array
    {
        return [
            $p->id,
            $p->user_id,
            $p->amount,
            $p->method,
            $p->reference_no ?? '',
            $p->status,
            $p->notes ?? '',
            optional($p->paid_at)->toDateTimeString(),
            optional($p->created_at)->toDateTimeString(),
        ];
    }

    public static function formatLeadRow(Lead $l): array
    {
        return [
            $l->id,
            $l->name,
            $l->phone,
            $l->email ?? '',
            $l->city ?? '',
            $l->source ?? 'Admin',
            $l->assigned_to ?? '',
            $l->status ?? 'new',
            $l->notes ?? '',
            $l->call_count ?? 0,
            optional($l->last_called_at)->toDateTimeString(),
            $l->created_by ?? '',
            optional($l->created_at)->toDateTimeString(),
        ];
    }

    public static function formatMailLogRow(MailLog $m): array
    {
        return [
            $m->id,
            $m->to_email,
            $m->subject,
            $m->type,
            $m->driver,
            $m->status,
            $m->error_message ?? '',
            optional($m->created_at)->toDateTimeString(),
        ];
    }

    public static function formatPaymentDetailRow(PaymentDetail $p): array
    {
        return [
            $p->id,
            $p->name,
            $p->email,
            $p->whatsapp,
            $p->upi_id,
            $p->bank_account ?? '',
            $p->ifsc_code ?? '',
            $p->project_name ?? '',
            $p->notes ?? '',
            $p->status ?? 'pending',
            $p->admin_note ?? '',
            optional($p->created_at)->toDateTimeString(),
        ];
    }

    public static function formatFeedbackRow(Feedback $f): array
    {
        return [
            $f->id,
            $f->name,
            $f->role ?? 'AI Trainer',
            $f->rating,
            $f->message,
            $f->is_approved ? 'Yes' : 'No',
            optional($f->created_at)->toDateTimeString(),
        ];
    }

    public static function formatVendorTeamMemberRow(VendorTeamMember $m): array
    {
        return [
            $m->id,
            $m->vendor_user_id,
            $m->name,
            $m->phone ?? '',
            $m->email ?? '',
            $m->role ?? '',
            $m->skills ?? '',
            $m->upi_id ?? '',
            $m->bank_account ?? '',
            $m->ifsc_code ?? '',
            $m->is_active ? 'Yes' : 'No',
            optional($m->created_at)->toDateTimeString(),
        ];
    }

    public static function formatVendorWorkEntryRow(VendorWorkEntry $w): array
    {
        return [
            $w->id,
            $w->vendor_user_id,
            $w->vendor_team_member_id ?? '',
            $w->project_id ?? '',
            $w->worker_name,
            $w->worker_upi ?? '',
            $w->work_title,
            $w->work_data ?? '',
            optional($w->work_date)->format('Y-m-d') ?? '',
            number_format((float) ($w->amount ?? 0), 2, '.', ''),
            $w->payment_status ?? 'due',
            $w->utr_ref ?? '',
            optional($w->paid_at)->toDateTimeString() ?? '',
            $w->notes ?? '',
            optional($w->created_at)->toDateTimeString(),
        ];
    }

    public static function formatTranscriptionClientMailRow(TranscriptionClientMail $cm): array
    {
        return [
            $cm->id,
            $cm->client_email,
            $cm->client_name ?? '',
            $cm->subject,
            $cm->message ?? '',
            json_encode($cm->job_ids_json ?? []),
            $cm->audio_ids_text ?? '',
            json_encode($cm->audio_links_json ?? []),
            $cm->json_filenames ?? '',
            $cm->status ?? 'passed',
            $cm->driver ?? '',
            $cm->error_message ?? '',
            optional($cm->sent_at ?? $cm->created_at)->toDateTimeString(),
        ];
    }
}
