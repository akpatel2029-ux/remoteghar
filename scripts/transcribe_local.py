#!/usr/bin/env python3
"""
Keyless built-in ASR engine using ffmpeg + wave + numpy + faster-whisper (CTranslate2, CPU int8).
Converts any audio/video extension to 16kHz mono PCM WAV via ffmpeg, then reads raw samples with
Python's built-in wave + numpy so PyAV (av.open) is completely bypassed.
"""
import json
import os
import subprocess
import sys
import tempfile
import time
import wave


def convert_to_wav(input_path: str, wav_path: str) -> None:
    cmd = [
        "ffmpeg",
        "-y",
        "-i",
        input_path,
        "-vn",
        "-ar",
        "16000",
        "-ac",
        "1",
        "-c:a",
        "pcm_s16le",
        wav_path,
    ]
    proc = subprocess.run(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)
    if proc.returncode != 0 or not os.path.isfile(wav_path) or os.path.getsize(wav_path) == 0:
        raise RuntimeError(f"ffmpeg conversion failed: {(proc.stderr or '')[-400:]}")


def load_wav_as_float32(wav_path: str):
    import numpy as np

    with wave.open(wav_path, "rb") as wf:
        frames = wf.readframes(wf.getnframes())
    audio = np.frombuffer(frames, dtype=np.int16).astype(np.float32) / 32768.0
    return audio


def main() -> int:
    started = time.monotonic()
    if len(sys.argv) < 3:
        print(json.dumps({"error": "Usage: transcribe_local.py <audio_path> <lang_code>"}))
        return 1

    audio_path = sys.argv[1]
    lang_code = sys.argv[2]  # 'en', 'hi', or 'gu'
    model_size = os.environ.get("WHISPER_MODEL", "base")

    if not os.path.isfile(audio_path):
        print(json.dumps({"error": f"Audio file not found: {audio_path}"}))
        return 1

    tmp_wav = None
    try:
        from faster_whisper import WhisperModel

        fd, tmp_wav = tempfile.mkstemp(suffix=".wav")
        os.close(fd)
        convert_to_wav(audio_path, tmp_wav)
        audio_array = load_wav_as_float32(tmp_wav)
        duration = round(float(len(audio_array)) / 16000.0, 2)

        model = WhisperModel(model_size, device="cpu", compute_type="int8", cpu_threads=2)

        try:
            segments_iter, info = model.transcribe(
                audio_array,
                language=lang_code,
                vad_filter=True,
                beam_size=5,
            )
            raw_segments = list(segments_iter)
        except Exception:
            segments_iter, info = model.transcribe(
                audio_array,
                language=lang_code,
                vad_filter=False,
                beam_size=3,
            )
            raw_segments = list(segments_iter)

        segments = []
        for idx, seg in enumerate(raw_segments, start=1):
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

        if duration <= 0:
            duration = round(float(getattr(info, "duration", 0.0) or 0.0), 2)

        elapsed = round(time.monotonic() - started, 2)
        print(json.dumps({
            "duration": duration,
            "processing_seconds": elapsed,
            "segments": segments,
        }, ensure_ascii=False))
        return 0
    except Exception as exc:
        print(json.dumps({"error": f"{type(exc).__name__}: {exc}"}))
        return 1
    finally:
        if tmp_wav and os.path.isfile(tmp_wav):
            try:
                os.remove(tmp_wav)
            except OSError:
                pass


if __name__ == "__main__":
    raise SystemExit(main())
