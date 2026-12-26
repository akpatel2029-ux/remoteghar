<?php

namespace App\Services;

use App\Models\MailLog;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailerService
{
    /**
     * Send email reliably and record pass/fail delivery status in mail_logs.
     * In production (MAIL_PREFER_APPS_SCRIPT=true), uses Google Apps Script HTTPS
     * MailApp first (avoids Render SMTP port blocks), with SMTP as fallback.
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
        $preferAppsScript = !app()->runningUnitTests() && (bool) config('mail.prefer_apps_script', false);

        if ($preferAppsScript) {
            $scriptError = null;
            try {
                $html = view($fallbackView, $fallbackData)->render();
                if (GoogleSheetSyncService::sendEmail($to, $subject, $html, $attachmentName, $attachmentHtml)) {
                    MailLog::create([
                        'to_email' => $to,
                        'subject' => $subject,
                        'type' => $type,
                        'driver' => 'apps_script',
                        'status' => 'passed',
                    ]);
                    return true;
                }
                $scriptError = 'Apps Script webhook returned non-ok response.';
            } catch (\Throwable $e) {
                $scriptError = 'Apps Script: ' . $e->getMessage();
                Log::warning("Apps Script mail failed ({$type} -> {$to}), trying SMTP fallback: {$scriptError}");
            }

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
                $err = ($scriptError ? $scriptError . ' | ' : '') . 'SMTP: ' . $e->getMessage();
                MailLog::create([
                    'to_email' => $to,
                    'subject' => $subject,
                    'type' => $type,
                    'driver' => 'none',
                    'status' => 'failed',
                    'error_message' => $err,
                ]);
                return false;
            }
        }

        // Default / Testing path: SMTP first, then Apps Script fallback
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
            if (GoogleSheetSyncService::sendEmail($to, $subject, $html, $attachmentName, $attachmentHtml)) {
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
