<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transcription &amp; Annotation Delivery</title>
</head>
<body style="margin:0;padding:24px;background:#071426;font-family:Arial,Helvetica,sans-serif;color:#e2e8f0;">
    <div style="max-width:640px;margin:0 auto;background:#0b1f3a;border:1px solid #1e3a5f;border-radius:16px;padding:28px;">
        <div style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#38bdf8;font-weight:bold;margin-bottom:8px;">
            Remote Ghar AI · Transcription [Annote]
        </div>
        <h2 style="margin:0 0 12px 0;color:#ffffff;font-size:20px;">
            {{ $subjectLine ?? 'Your Audio Transcription & JSON Annotation Files' }}
        </h2>

        @if(!empty($clientName))
            <p style="margin:0 0 12px 0;color:#cbd5e1;font-size:14px;">Hello {{ $clientName }},</p>
        @else
            <p style="margin:0 0 12px 0;color:#cbd5e1;font-size:14px;">Hello,</p>
        @endif

        @if(!empty($customMessage))
            <div style="margin:0 0 18px 0;padding:12px 14px;background:#102a43;border-left:3px solid #0ea5e9;border-radius:8px;color:#f1f5f9;font-size:14px;line-height:1.5;white-space:pre-line;">{{ $customMessage }}</div>
        @endif

        <p style="margin:0 0 14px 0;color:#cbd5e1;font-size:13px;">
            Please find the attached <strong>.json</strong> annotation file(s) along with the direct audio file link(s) below:
        </p>

        @foreach($items ?? [] as $item)
            <div style="margin-bottom:12px;padding:14px;background:#102a43;border:1px solid #243b53;border-radius:12px;">
                <div style="font-size:14px;font-weight:bold;color:#ffffff;margin-bottom:4px;">
                    {{ $item['audio_id'] }} · {{ $item['language'] }} ({{ $item['language_code'] }})
                </div>
                <div style="font-size:12px;color:#94a3b8;margin-bottom:8px;">
                    File: {{ $item['original_filename'] }} · Duration: {{ number_format((float) ($item['duration'] ?? 0), 2) }}s · Segments: {{ $item['segment_count'] ?? 0 }} · JSON: <strong>{{ $item['json_filename'] }}</strong>
                </div>
                @if(!empty($item['audio_url']))
                    <a href="{{ $item['audio_url'] }}" style="display:inline-block;padding:8px 14px;background:#0ea5e9;color:#ffffff;text-decoration:none;border-radius:8px;font-size:12px;font-weight:bold;">
                        Download / Listen Full Audio
                    </a>
                    <div style="margin-top:6px;font-size:11px;color:#38bdf8;word-break:break-all;">
                        Audio Link: <a href="{{ $item['audio_url'] }}" style="color:#38bdf8;">{{ $item['audio_url'] }}</a>
                    </div>
                @else
                    <div style="font-size:11px;color:#fbbf24;">Audio file link unavailable (JSON attached).</div>
                @endif
            </div>
        @endforeach

        <div style="margin-top:20px;padding-top:14px;border-top:1px solid #1e3a5f;font-size:11px;color:#94a3b8;">
            Sent on {{ $sentAtIst ?? now('Asia/Kolkata')->format('d M Y, h:i:s A') }} IST via Remote Ghar AI.
        </div>
    </div>
</body>
</html>
