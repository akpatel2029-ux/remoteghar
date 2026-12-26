<?php

namespace App\Services;

use App\Models\MailLog;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailerService
{
    /**
     * Send email via SMTP first, then fall back to Google Apps Script HTTPS webhook,
     * and record pass/fail delivery status in mail_logs for the Admin Dashboard.
     */
    public static function send(
        string $to,
        string $subject,
        Mailable $mailable,
        string $fallbackView,
        array $fallbackData,
        string $type = 'general',
        ?string $attachmentName = null,
        ?string $attachmentHtml = null
    ): bool {
        $smtpError = null;

        try {
            Mail::to($to)->send($mailable);
            MailLog::create([
                'to_email' => $to,
                'subject' => $subject,
                'type' => $type,
                'driver' => 'smtp',
                'status' => 'passed',
            ]);
            return true;
        } catch (\Throwable $e) {
            $smtpError = $e->getMessage();
            Log::warning("SMTP mail failed ({$type} -> {$to}), trying Apps Script fallback: {$smtpError}");
        }

        try {
            $html = view($fallbackView, $fallbackData)->render();
            $sent = GoogleSheetSyncService::sendEmail($to, $subject, $html, $attachmentName, $attachmentHtml);

            if ($sent) {
                MailLog::create([
                    'to_email' => $to,
                    'subject' => $subject,
                    'type' => $type,
                    'driver' => 'apps_script',
                    'status' => 'passed',
                ]);
                return true;
            }
        } catch (\Throwable $e) {
            $smtpError = ($smtpError ? $smtpError . ' | ' : '') . 'Apps Script: ' . $e->getMessage();
        }

        MailLog::create([
            'to_email' => $to,
            'subject' => $subject,
            'type' => $type,
            'driver' => 'none',
            'status' => 'failed',
            'error_message' => $smtpError ?: 'Apps Script webhook returned non-ok response.',
        ]);

        return false;
    }
}
