<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate — {{ $certification->certificate_code }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 18px;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #0b1f3a;
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            color: #0b1f3a;
        }
        .outer {
            background-color: #0b1f3a;
            padding: 16px;
        }
        .frame {
            background-color: #ffffff;
            border: 4px solid #0ea5e9;
            padding: 10px;
        }
        .cert {
            border: 3px solid #1464b4;
            padding: 28px 36px;
            text-align: center;
            background-color: #f8fcff;
        }
        .top-bar {
            height: 6px;
            background-color: #0ea5e9;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0b1f3a;
            text-transform: uppercase;
        }
        .brand span {
            color: #0ea5e9;
        }
        .congrats-pill {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 18px;
            background-color: #10b981;
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .title {
            font-size: 30px;
            font-weight: bold;
            margin: 14px 0 6px;
            color: #1464b4;
        }
        .sub {
            font-size: 13px;
            color: #475569;
            margin: 0;
        }
        .name {
            font-size: 30px;
            font-weight: bold;
            color: #0b1f3a;
            margin: 16px auto 10px;
            border-bottom: 3px solid #0ea5e9;
            display: inline-block;
            padding: 0 22px 6px;
        }
        .congrats-box {
            width: 82%;
            margin: 12px auto;
            padding: 10px 16px;
            background-color: #e0f2fe;
            border: 1px solid #7dd3fc;
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .desc {
            font-size: 14px;
            line-height: 1.6;
            color: #334155;
            width: 84%;
            margin: 10px auto 20px;
        }
        .badge-table {
            width: 80%;
            margin: 0 auto 20px;
            border-collapse: separate;
            border-spacing: 10px 0;
        }
        .chip {
            padding: 7px 12px;
            font-size: 11px;
            font-weight: bold;
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            text-align: center;
        }
        .chip-green {
            background-color: #d1fae5;
            color: #047857;
            border-color: #a7f3d0;
        }
        .chip-gold {
            background-color: #fef3c7;
            color: #b45309;
            border-color: #fde68a;
        }
        .meta-table {
            width: 100%;
            border-top: 2px dashed #cbd5e1;
            padding-top: 14px;
            font-size: 12px;
            color: #475569;
        }
        .meta-table td {
            padding-top: 12px;
        }
        .code {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 12px;
            font-weight: bold;
            color: #1464b4;
            background-color: #e0f2fe;
            padding: 3px 8px;
        }
    </style>
</head>
<body>
    <div class="outer">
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

                <table class="badge-table">
                    <tr>
                        <td class="chip">TRACK: {{ strtoupper($certification->language) }}</td>
                        <td class="chip chip-green">STATUS: VERIFIED &amp; COMPLETED</td>
                        <td class="chip chip-gold">SCORE: {{ $certification->score ?? 100 }}%</td>
                    </tr>
                </table>

                <table class="meta-table">
                    <tr>
                        <td style="text-align:left; width:40%;">
                            <strong>Certificate Code:</strong> <span class="code">{{ $certification->certificate_code }}</span>
                        </td>
                        <td style="text-align:center; width:30%;">
                            <strong>Issued On:</strong> {{ optional($certification->issued_at)->format('d M Y') ?? date('d M Y') }}
                        </td>
                        <td style="text-align:right; width:30%;">
                            <strong>Authorized By:</strong> Remote Ghar AI
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
