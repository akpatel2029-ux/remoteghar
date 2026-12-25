<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Remote Ghar AI</title>
</head>
<body style="margin:0;padding:0;background-color:#0f0f24;font-family:'Segoe UI',Arial,sans-serif;color:#f5f3ef;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f0f24;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#13132b;border:1px solid rgba(255,255,255,0.12);border-radius:20px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px;border-bottom:1px solid rgba(255,255,255,0.10);background-color:#111129;">
                            <table cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-right:14px;">
                                        @if(isset($message) && is_file(public_path('img/Logo.jfif')))
                                            <img src="{{ $message->embed(public_path('img/Logo.jfif')) }}" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #fe5015;display:block;object-fit:cover;">
                                        @else
                                            <img src="https://remoteghar.onrender.com/media/Logo.jfif" alt="Remote Ghar AI" width="48" height="48" style="border-radius:12px;border:2px solid #fe5015;display:block;object-fit:cover;">
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-size:20px;font-weight:800;letter-spacing:-0.5px;color:#f5f3ef;">
                                            Remote Ghar <span style="color:#fe5015;">AI</span>
                                        </div>
                                        <div style="font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:rgba(245,243,239,0.6);margin-top:3px;">
                                            INDIA · THE HUMAN LAYER BEHIND AI
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <div style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:rgba(254,80,21,0.15);border:1px solid rgba(254,80,21,0.4);color:#fe5015;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">
                                CONGRATULATIONS
                            </div>
                            <h1 style="margin:18px 0 12px;font-size:24px;line-height:1.25;color:#ffffff;">
                                Welcome to Remote Ghar AI, {{ $user->name }}!
                            </h1>
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.65;color:rgba(245,243,239,0.82);">
                                Congratulations! Your Remote Ghar AI account has been successfully created. You can now explore live projects, apply directly, join project groups, and apply for official certification.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f0f24;border:1px solid rgba(255,255,255,0.10);border-radius:14px;margin:20px 0;">
                                <tr>
                                    <td style="padding:16px 20px;font-size:13px;color:rgba(245,243,239,0.85);line-height:1.7;">
                                        <strong style="color:#fe5015;">Account Email:</strong> {{ $user->email }}<br>
                                        <strong style="color:#fe5015;">Payment Support:</strong> Every project payment via Bank-to-Bank &amp; UPI
                                    </td>
                                </tr>
                            </table>
                            <table cellpadding="0" cellspacing="0" style="margin-top:24px;">
                                <tr>
                                    <td style="background-color:#fe5015;border-radius:999px;">
                                        <a href="{{ url('/projects') }}" style="display:inline-block;padding:13px 26px;font-size:13px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            Explore Live Projects →
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;border-top:1px solid rgba(255,255,255,0.08);font-size:11px;color:rgba(245,243,239,0.5);">
                            © {{ date('Y') }} Remote Ghar AI · India · Need help? Use Live Chat with Team on our website.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
