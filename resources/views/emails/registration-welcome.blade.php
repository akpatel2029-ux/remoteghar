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
    <title>Welcome to Remote Ghar AI</title>
</head>
<body style="margin:0;padding:0;background-color:#08172b;font-family:'Segoe UI',Arial,sans-serif;color:#ffffff;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#08172b;padding:36px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#102a43;border:1px solid #2a2a4a;border-radius:22px;overflow:hidden;">
                    <tr>
                        <td style="padding:26px 32px;border-bottom:1px solid #262645;background:linear-gradient(135deg,#0e2540 0%,#19193d 100%);">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="60" valign="middle">
                                        @if(isset($message) && is_file(public_path('img/Logo.jfif')))
                                            <img src="{{ $message->embed(public_path('img/Logo.jfif')) }}" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #0ea5e9;display:block;object-fit:cover;">
                                        @else
                                            <img src="{{ $baseUrl }}/img/Logo.jfif" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #0ea5e9;display:block;object-fit:cover;">
                                        @endif
                                    </td>
                                    <td valign="middle">
                                        <div style="font-size:21px;font-weight:800;letter-spacing:-0.4px;color:#ffffff;">
                                            Remote Ghar <span style="color:#0ea5e9;">AI</span>
                                        </div>
                                        <div style="font-size:11px;letter-spacing:1.6px;text-transform:uppercase;color:#a5a3bd;margin-top:3px;">
                                            GLOBAL AI WORKFORCE · REMOTE GHAR AI
                                        </div>
                                    </td>
                                    <td align="right" valign="middle">
                                        <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:#261a24;border:1px solid #0ea5e9;color:#0ea5e9;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">
                                            ACTIVE
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 32px;">
                            <div style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:rgba(14,165,233,0.16);border:1px solid rgba(14,165,233,0.45);color:#7dd3fc;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">
                                CONGRATULATIONS · ACCOUNT READY
                            </div>
                            <h1 style="margin:18px 0 12px;font-size:25px;line-height:1.25;color:#ffffff;">
                                Welcome to Remote Ghar AI, {{ $user->name }}!
                            </h1>
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.7;color:#d6d4e6;">
                                Your Remote Ghar AI account is now active. Explore live AI training, data annotation, and speech collection projects, join project groups, and apply for official certification.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0b1f3a;border:1px solid #2b2b4d;border-radius:14px;margin:20px 0;">
                                <tr>
                                    <td style="padding:18px 20px;font-size:13px;color:#e8e6f3;line-height:1.8;">
                                        <div><strong style="color:#0ea5e9;">Account Email:</strong> {{ $user->email }}</div>
                                        <div><strong style="color:#0ea5e9;">Role &amp; Tier:</strong> {{ ucfirst($user->role ?? 'trainer') }} · {{ $user->tier ?? 'Bronze' }}</div>
                                        <div><strong style="color:#0ea5e9;">Payment Support:</strong> Direct Bank-to-Bank &amp; UPI</div>
                                    </td>
                                </tr>
                            </table>
                            <table cellpadding="0" cellspacing="0" style="margin-top:26px;">
                                <tr>
                                    <td style="background-color:#0ea5e9;border-radius:999px;">
                                        <a href="{{ $baseUrl }}/projects" style="display:inline-block;padding:13px 26px;font-size:13px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            Explore Live Projects →
                                        </a>
                                    </td>
                                    <td width="12"></td>
                                    <td style="border:1px solid #3c3c66;border-radius:999px;">
                                        <a href="{{ $baseUrl }}/trainer/dashboard" style="display:inline-block;padding:12px 22px;font-size:13px;font-weight:600;color:#ffffff;text-decoration:none;">
                                            Open Dashboard
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;border-top:1px solid #262645;background-color:#101026;font-size:11px;color:#8e8ca8;line-height:1.6;">
                            © {{ date('Y') }} Remote Ghar AI · India · <a href="{{ $baseUrl }}/live-chat" style="color:#0ea5e9;text-decoration:none;">Live Chat Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
