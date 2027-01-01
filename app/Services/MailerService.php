<?php

namespace App\Services;

use App\Models\MailLog;
use App\Models\SiteSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailerService
{
    /**
     * Apply dynamic mail credentials (Mail ID & App Password) stored in SiteSettings
     * so Admin Manage Account updates take effect immediately on all outgoing emails.
     */
    public static function applyDynamicMailConfig(): void
    {
        try {
            $username = trim((string) SiteSetting::getValue('mail_username', ''));
            $password = trim((string) SiteSetting::getValue('mail_password', ''));
            $fromAddress = trim((string) SiteSetting::getValue('mail_from_address', ''));
            $fromName = trim((string) SiteSetting::getValue('mail_from_name', ''));

            if ($username !== '') {
                config(['mail.mailers.smtp.username' => $username]);
                if ($fromAddress === '') {
                    $fromAddress = $username;
                }
            }
            if ($password !== '') {
                config(['mail.mailers.smtp.password' => $password]);
            }
            if ($fromAddress !== '') {
                config(['mail.from.address' => $fromAddress]);
            }
            if ($fromName !== '') {
                config(['mail.from.name' => $fromName]);
            }

            if ($username !== '' || $password !== '' || $fromAddress !== '') {
                Mail::purge('smtp');
            }
        } catch (\Throwable $e) {
            Log::debug('Dynamic mail config skipped: ' . $e->getMessage());
        }
    }

    private static function recordLog(string $to, string $subject, string $type, string $driver, string $status, ?string $error = null): void
    {
        $log = MailLog::create([
            'to_email' => $to,
            'subject' => $subject,
            'type' => $type,
            'driver' => $driver,
            'status' => $status,
            'error_message' => $error,
        ]);

        GoogleSheetSyncService::upsertRow('MailLogs', GoogleSheetSyncService::formatMailLogRow($log));
    }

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
        ?string $attachmentContent = null,
        string $attachmentMime = 'text/html',
        array $extraAttachments = []
    ): bool {
        $meta = self::sendWithMeta(
            $to,
            $subject,
            $mailable,
            $fallbackView,
            $fallbackData,
            $type,
            $attachmentName,
            $attachmentContent,
            $attachmentMime,
            $extraAttachments
        );
        return $meta['ok'];
    }

    /**
     * @param array<int, array{name:string,content:string,mime?:string}> $extraAttachments
     * @return array{ok:bool,driver:string,error:?string}
     */
    public static function sendWithMeta(
        string $to,
        string $subject,
        Mailable $mailable,
        string $fallbackView,
        array $fallbackData,
        string $type = 'general',
        ?string $attachmentName = null,
        ?string $attachmentContent = null,
        string $attachmentMime = 'text/html',
        array $extraAttachments = []
    ): array {
        self::applyDynamicMailConfig();

        $preferAppsScript = !app()->runningUnitTests() && (bool) config('mail.prefer_apps_script', false);

        if ($preferAppsScript) {
            $scriptError = null;
            try {
                $html = view($fallbackView, $fallbackData)->render();
                if (GoogleSheetSyncService::sendEmail($to, $subject, $html, $attachmentName, $attachmentContent, $attachmentMime, $extraAttachments)) {
                    self::recordLog($to, $subject, $type, 'apps_script', 'passed');
                    return ['ok' => true, 'driver' => 'apps_script', 'error' => null];
                }
                $scriptError = 'Apps Script webhook returned non-ok response.';
            } catch (\Throwable $e) {
                $scriptError = 'Apps Script: ' . $e->getMessage();
                Log::warning("Apps Script mail failed ({$type} -> {$to}), trying SMTP fallback: {$scriptError}");
            }

            try {
                Mail::to($to)->send($mailable);
                self::recordLog($to, $subject, $type, 'smtp', 'passed');
                return ['ok' => true, 'driver' => 'smtp', 'error' => null];
            } catch (\Throwable $e) {
                $err = ($scriptError ? $scriptError . ' | ' : '') . 'SMTP: ' . $e->getMessage();
                self::recordLog($to, $subject, $type, 'none', 'failed', $err);
                return ['ok' => false, 'driver' => 'none', 'error' => $err];
            }
        }

        // Default / Testing path: SMTP first, then Apps Script fallback
        $smtpError = null;
        try {
            Mail::to($to)->send($mailable);
            self::recordLog($to, $subject, $type, 'smtp', 'passed');
            return ['ok' => true, 'driver' => 'smtp', 'error' => null];
        } catch (\Throwable $e) {
            $smtpError = $e->getMessage();
            Log::warning("SMTP mail failed ({$type} -> {$to}), trying Apps Script fallback: {$smtpError}");
        }

        try {
            $html = view($fallbackView, $fallbackData)->render();
            if (GoogleSheetSyncService::sendEmail($to, $subject, $html, $attachmentName, $attachmentContent, $attachmentMime, $extraAttachments)) {
                self::recordLog($to, $subject, $type, 'apps_script', 'passed');
                return ['ok' => true, 'driver' => 'apps_script', 'error' => null];
            }
        } catch (\Throwable $e) {
            $smtpError = ($smtpError ? $smtpError . ' | ' : '') . 'Apps Script: ' . $e->getMessage();
        }

        $finalErr = $smtpError ?: 'Apps Script webhook returned non-ok response.';
        self::recordLog($to, $subject, $type, 'none', 'failed', $finalErr);

        return ['ok' => false, 'driver' => 'none', 'error' => $finalErr];
    }
}
