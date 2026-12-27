<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate — {{ $certification->certificate_code }}</title>
    <style>
        body { margin:0; padding:28px; background:linear-gradient(135deg,#0b1f3a 0%,#1464b4 50%,#0ea5e9 100%); font-family:'Segoe UI',Arial,sans-serif; color:#0b1f3a; }
        .frame { max-width:860px; margin:0 auto; background:#ffffff; border-radius:24px; padding:12px; box-shadow:0 24px 60px rgba(11,31,58,0.45); }
        .cert { border:3px solid #1464b4; border-radius:18px; padding:40px 44px; text-align:center; background:linear-gradient(180deg,#ffffff 0%,#f0f9ff 100%); position:relative; }
        .top-bar { height:8px; background:linear-gradient(90deg,#1464b4,#0ea5e9,#10b981,#f59e0b,#1464b4); border-radius:999px; margin-bottom:24px; }
        .brand { font-size:22px; font-weight:900; letter-spacing:1.5px; color:#0b1f3a; text-transform:uppercase; }
        .brand span { color:#0ea5e9; }
        .congrats-pill { display:inline-block; margin-top:16px; padding:8px 22px; border-radius:999px; background:linear-gradient(90deg,#10b981,#0ea5e9); color:#ffffff; font-size:12px; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
        .title { font-size:34px; font-weight:900; margin:14px 0 6px; color:#1464b4; letter-spacing:-0.5px; }
        .sub { font-size:13px; color:#475569; margin:0; }
        .name { font-size:34px; font-weight:800; color:#0b1f3a; margin:18px auto 10px; border-bottom:3px solid #0ea5e9; display:inline-block; padding:0 18px 8px; }
        .congrats-box { max-width:640px; margin:14px auto; padding:14px 20px; border-radius:14px; background:linear-gradient(90deg,rgba(14,165,233,0.12),rgba(16,185,129,0.12)); border:1px solid rgba(14,165,233,0.35); font-size:14px; font-weight:600; color:#0f172a; }
        .desc { font-size:15px; line-height:1.7; color:#334155; max-width:640px; margin:12px auto 26px; }
        .badge-row { display:flex; justify-content:center; gap:14px; flex-wrap:wrap; margin-bottom:24px; }
        .chip { padding:7px 14px; border-radius:10px; font-size:12px; font-weight:700; background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; }
        .chip.gold { background:#fef3c7; color:#b45309; border-color:#fde68a; }
        .chip.green { background:#d1fae5; color:#047857; border-color:#a7f3d0; }
        .meta { display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px; border-top:2px dashed #cbd5e1; padding-top:18px; font-size:12px; color:#475569; }
        .code { font-family:monospace; font-size:13px; font-weight:800; color:#1464b4; background:#e0f2fe; padding:3px 8px; border-radius:6px; }
    </style>
</head>
<body>
    <div class="frame">
        <div class="cert">
            <div class="top-bar"></div>
            <div class="brand">Remote Ghar <span>AI</span></div>
            <div class="congrats-pill">Congratulations · Verified Completion</div>
            <div class="title">Certificate of Achievement</div>
            <p class="sub">This official credential is proudly awarded to</p>
            <div class="name">{{ $recipientName }}</div>

            <div class="congrats-box">
                Congratulations on successfully completing your Remote Ghar AI verification &amp; milestone!
            </div>

            <p class="desc">
                In recognition of outstanding dedication, quality accuracy, and verified completion with
                <strong>Remote Ghar AI</strong> in <strong>{{ $certification->language }}</strong>
                @if($certification->project_name)
                    for <strong>{{ $certification->project_name }}</strong>
                @endif.
            </p>

            <div class="badge-row">
                <span class="chip">TRACK: {{ strtoupper($certification->language) }}</span>
                <span class="chip green">STATUS: VERIFIED &amp; COMPLETED</span>
                <span class="chip gold">SCORE: {{ $certification->score ?? 100 }}%</span>
            </div>

            <div class="meta">
                <div><strong>Certificate Code:</strong> <span class="code">{{ $certification->certificate_code }}</span></div>
                <div><strong>Issued On:</strong> {{ optional($certification->issued_at)->format('d M Y') ?? date('d M Y') }}</div>
                <div><strong>Authorized By:</strong> Remote Ghar AI</div>
            </div>
        </div>
    </div>
</body>
</html>
