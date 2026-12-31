#!/usr/bin/env python3
"""
Keyless built-in ASR engine using faster-whisper (CTranslate2, CPU int8).
Outputs JSON segments with timestamps and duration for Remote Ghar AI <transcription[annote]>.
"""
import json
import os
import sys


def main() -> int:
    if len(sys.argv) < 3:
        print(json.dumps({"error": "Usage: transcribe_local.py <audio_path> <lang_code>"}))
        return 1

    audio_path = sys.argv[1]
    lang_code = sys.argv[2]  # 'en', 'hi', or 'gu'
    model_size = os.environ.get("WHISPER_MODEL", "base")

    if not os.path.isfile(audio_path):
        print(json.dumps({"error": f"Audio file not found: {audio_path}"}))
        return 1

    try:
        from faster_whisper import WhisperModel
    except ImportError as exc:
        print(json.dumps({"error": f"faster-whisper not installed: {exc}"}))
        return 2

    model = WhisperModel(model_size, device="cpu", compute_type="int8")
    segments_iter, info = model.transcribe(
        audio_path,
        language=lang_code,
        vad_filter=True,
        beam_size=5,
    )

    segments = []
    for idx, seg in enumerate(segments_iter, start=1):
        text = (seg.text or "").strip()
        if not text:
            continue
        segments.append({
            "segment_id": idx,
            "start": round(float(seg.start), 2),
            "end": round(float(seg.end), 2),
            "speaker_id": "speaker_1",
            "text": text,
        })

    duration = round(float(getattr(info, "duration", 0.0) or 0.0), 2)
    print(json.dumps({
        "duration": duration,
        "segments": segments,
    }, ensure_ascii=False))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
