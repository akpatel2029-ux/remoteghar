#!/usr/bin/env python3
"""
Keyless built-in ASR engine using ffmpeg + wave + numpy + faster-whisper (CTranslate2, CPU int8).
Uses native-script initial_prompt for English, Hindi (Devanagari), and Gujarati (Gujarati script)
to prevent Urdu/Arabic or Hinglish script drift.
"""
import json
import os
import re
import subprocess
import sys
import tempfile
import time
import wave

INITIAL_PROMPTS = {
    "en": "This is clear English speech. Transcribe verbatim in English with proper punctuation.",
    "hi": "यह शुद्ध हिंदी भाषा का ऑडियो है। कृपया केवल हिंदी देवनागरी लिपि में सही विराम चिह्नों के साथ लिखें।",
    "gu": "આ શુદ્ધ ગુજરાતી ભાષાનો ઓડિયો છે. કૃપા કરીને માત્ર ગુજરાતી લિપિમાં જ યોગ્ય વિરામચિહ્નો સાથે લખો.",
}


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
    return np.frombuffer(frames, dtype=np.int16).astype(np.float32) / 32768.0


def clean_script(text: str, lang_code: str) -> str:
    # Remove any stray Arabic/Urdu Unicode block characters for Hindi/Gujarati
    if lang_code in ("hi", "gu"):
        text = re.sub(r"[\u0600-\u06FF\u0750-\u077F\u08A0-\u08FF\uFB50-\uFDFF\uFE70-\uFEFF]+", "", text)
    return re.sub(r"\s+", " ", text).strip()


def main() -> int:
    started = time.monotonic()
    if len(sys.argv) < 3:
        print(json.dumps({"error": "Usage: transcribe_local.py <audio_path> <lang_code>"}))
        return 1

    audio_path = sys.argv[1]
    lang_code = sys.argv[2]  # 'en', 'hi', or 'gu'
    model_size = sys.argv[3] if len(sys.argv) >= 4 and sys.argv[3] else os.environ.get("WHISPER_MODEL", "tiny")
    initial_prompt = INITIAL_PROMPTS.get(lang_code, INITIAL_PROMPTS["en"])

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

        cpu_threads = int(os.environ.get("OMP_NUM_THREADS", "2"))
        model = WhisperModel(model_size, device="cpu", compute_type="int8", cpu_threads=cpu_threads, num_workers=1)

        def run_transcribe(use_vad: bool):
            segments_iter, info_obj = model.transcribe(
                audio_array,
                language=lang_code,
                task="transcribe",
                initial_prompt=initial_prompt,
                condition_on_previous_text=False,
                vad_filter=use_vad,
                beam_size=2 if model_size in ("small", "medium") else 1,
                best_of=1,
            )
            return list(segments_iter), info_obj

        raw_segments = []
        info = None
        try:
            raw_segments, info = run_transcribe(True)
        except Exception:
            raw_segments = []

        if not raw_segments:
            raw_segments, info = run_transcribe(False)

        segments = []
        for idx, seg in enumerate(raw_segments, start=1):
            text = clean_script((seg.text or "").strip(), lang_code)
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
