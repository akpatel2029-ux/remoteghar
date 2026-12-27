<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $mailSubject }}</title>
</head>
<body style="margin:0;padding:24px;background:#f0f6ff;font-family:'Segoe UI',Arial,sans-serif;color:#0b1f3a;">
    <div style="max-width:640px;margin:0 auto;background:#ffffff;border:2px solid #0ea5e9;border-radius:18px;overflow:hidden;box-shadow:0 12px 32px rgba(14,165,233,0.12);">
        <div style="background:linear-gradient(135deg,#0b1f3a 0%,#1464b4 60%,#0ea5e9 100%);padding:26px 32px;color:#ffffff;">
            <div style="font-size:11px;letter-spacing:2.5px;text-transform:uppercase;color:#bae6fd;font-weight:700;">REMOTE GHAR AI · HR DEPARTMENT</div>
            <h1 style="margin:8px 0 0;font-size:22px;font-weight:800;color:#ffffff;">{{ $positionTitle ?: 'Hiring & Onboarding Update' }}</h1>
        </div>

        <div style="padding:28px 32px;line-height:1.7;font-size:14px;color:#1e293b;">
            <p style="margin:0 0 14px;">Dear <strong>{{ $candidateName }}</strong>,</p>
            <div style="white-space:pre-line;background:#f8fbff;border-left:4px solid #0ea5e9;padding:16px 18px;border-radius:8px;color:#0f172a;">{{ $messageBody }}</div>

            <div style="margin-top:24px;padding-top:16px;border-top:1px solid #e2e8f0;font-size:13px;color:#475569;">
                Warm regards,<br>
                <strong style="color:#1464b4;">{{ $hrName }}</strong><br>
                Remote Ghar AI · Human Resources
            </div>
        </div>
    </div>
</body>
</html>
