@php
    $baseUrl = rtrim(config('app.url') ?: 'https://remoteghar.onrender.com', '/');
    if (str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
        $baseUrl = 'https://remoteghar.onrender.com';
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Solved — Remote Ghar AI</title>
</head>
<body style="margin:0;padding:0;background-color:#0b0b1a;font-family:'Segoe UI',Arial,sans-serif;color:#f5f3ef;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0b0b1a;padding:36px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#13132b;border:1px solid #2a2a4a;border-radius:22px;overflow:hidden;">
                    <tr>
                        <td style="padding:26px 32px;border-bottom:1px solid #262645;background:linear-gradient(135deg,#111129 0%,#19193d 100%);">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="60" valign="middle">
                                        @if(isset($message) && is_file(public_path('img/Logo.jfif')))
                                            <img src="{{ $message->embed(public_path('img/Logo.jfif')) }}" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #fe5015;display:block;object-fit:cover;">
                                        @else
                                            <img src="{{ $baseUrl }}/media/Logo.jfif" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #fe5015;display:block;object-fit:cover;">
                                        @endif
                                    </td>
                                    <td valign="middle">
                                        <div style="font-size:21px;font-weight:800;letter-spacing:-0.4px;color:#ffffff;">
                                            Remote Ghar <span style="color:#fe5015;">AI</span>
                                        </div>
                                        <div style="font-size:11px;letter-spacing:1.6px;text-transform:uppercase;color:#a5a3bd;margin-top:3px;">
                                            SUPPORT &amp; QUERY DESK
                                        </div>
                                    </td>
                                    <td align="right" valign="middle">
                                        <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:rgba(16,185,129,0.16);border:1px solid #34d399;color:#34d399;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">
                                            SOLVED
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 32px;">
                            <div style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.4);color:#34d399;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">
                                TICKET SOLVED · {{ $queryRecord->ticket_id }}
                            </div>
                            <h1 style="margin:18px 0 12px;font-size:24px;line-height:1.25;color:#ffffff;">
                                Your ticket has been resolved, {{ $queryRecord->name }}!
                            </h1>
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.7;color:#d6d4e6;">
                                Our team has reviewed your query and provided the official solution below.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f0f24;border:1px solid #2b2b4d;border-radius:14px;margin:16px 0;">
                                <tr>
                                    <td style="padding:16px 20px;font-size:13px;color:#b8b6cc;line-height:1.7;">
                                        <strong style="color:#fe5015;">Your Original Query ({{ $queryRecord->ticket_id }}):</strong><br>
                                        {{ $queryRecord->question }}
                                    </td>
                                </tr>
                            </table>
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0d2220;border:1px solid rgba(52,211,153,0.45);border-radius:14px;margin:16px 0;">
                                <tr>
                                    <td style="padding:18px 20px;font-size:14px;color:#ecfdf5;line-height:1.75;">
                                        <strong style="color:#34d399;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Official Solution:</strong><br>
                                        {{ $queryRecord->admin_answer }}
                                    </td>
                                </tr>
                            </table>
                            <table cellpadding="0" cellspacing="0" style="margin-top:24px;">
                                <tr>
                                    <td style="background-color:#fe5015;border-radius:999px;">
                                        <a href="{{ $baseUrl }}/live-chat" style="display:inline-block;padding:13px 26px;font-size:13px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            Visit Remote Ghar AI →
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;border-top:1px solid #262645;background-color:#101026;font-size:11px;color:#8e8ca8;">
                            © {{ date('Y') }} Remote Ghar AI · India · Ticket {{ $queryRecord->ticket_id }} Resolved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
