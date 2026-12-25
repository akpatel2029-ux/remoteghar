<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate — {{ $certification->certificate_code }}</title>
    <style>
        body { margin:0; padding:30px; background:#0f0f24; font-family:'Segoe UI',Arial,sans-serif; color:#f5f3ef; }
        .cert { max-width:820px; margin:0 auto; background:#13132b; border:3px solid #fe5015; border-radius:20px; padding:48px; text-align:center; }
        .brand { font-size:22px; font-weight:800; letter-spacing:1px; color:#ffffff; }
        .brand span { color:#fe5015; }
        .eyebrow { font-size:12px; letter-spacing:3px; text-transform:uppercase; color:#fe5015; margin-top:18px; }
        .title { font-size:36px; font-weight:800; margin:12px 0; color:#ffffff; }
        .name { font-size:30px; font-weight:700; color:#f5b90a; margin:20px 0 12px; border-bottom:1px solid rgba(255,255,255,0.18); display:inline-block; padding-bottom:8px; }
        .desc { font-size:15px; line-height:1.7; color:rgba(245,243,239,0.85); max-width:600px; margin:10px auto 28px; }
        .meta { display:flex; justify-content:space-between; border-top:1px solid rgba(255,255,255,0.15); padding-top:20px; font-size:12px; color:rgba(245,243,239,0.7); }
    </style>
</head>
<body>
    <div class="cert">
        <div class="brand">Remote Ghar <span>AI</span></div>
        <div class="eyebrow">Certificate of Achievement</div>
        <div class="title">Official Verification</div>
        <p style="font-size:14px;color:rgba(245,243,239,0.7);">This certificate is proudly presented to</p>
        <div class="name">{{ $recipientName }}</div>
        <p class="desc">
            For successfully completing and being verified by <strong>Remote Ghar AI</strong> in
            <strong>{{ $certification->language }}</strong>
            @if($certification->project_name)
                ({{ $certification->project_name }})
            @endif
            with high quality and commitment.
        </p>
        <div class="meta">
            <div><strong>Certificate ID:</strong> {{ $certification->certificate_code }}</div>
            <div><strong>Issued:</strong> {{ optional($certification->issued_at)->format('d M Y') ?? date('d M Y') }}</div>
            <div><strong>Authorized By:</strong> Remote Ghar AI Admin</div>
        </div>
    </div>
</body>
</html>
