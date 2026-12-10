"""Gemini-backed menu recommendation with an offline rule-based fallback.

The service never exposes the API key to the browser.  The PHP app calls this
service server-side; the key is read only from GEMINI_API_KEY in the backend
environment (or the project .env when running locally).
"""

from __future__ import annotations

import json
import logging
import os
import sys
import time
import urllib.error
import urllib.request
from pathlib import Path
from typing import Any

sys.path.insert(0, str(Path(__file__).resolve().parent))

import rag

logger = logging.getLogger("ai_service")
_API_BASE = "https://generativelanguage.googleapis.com/v1beta"
_MODEL = os.getenv("GEMINI_MODEL", "gemini-3.5-flash-lite")
_EMBED_MODEL = os.getenv("GEMINI_EMBEDDING_MODEL", "gemini-embedding-2")


def _post_json(url: str, payload: dict[str, Any], api_key: str, timeout: int = 30) -> dict[str, Any]:
    request = urllib.request.Request(
        url,
        data=json.dumps(payload, ensure_ascii=False).encode("utf-8"),
        headers={
            "Content-Type": "application/json",
            "x-goog-api-key": api_key,
        },
        method="POST",
    )
    with urllib.request.urlopen(request, timeout=timeout) as response:
        return json.loads(response.read().decode("utf-8"))


def _generate(prompt: str, api_key: str) -> str:
    url = f"{_API_BASE}/models/{_MODEL}:generateContent?key={api_key}"
    payload = {
        "contents": [{"role": "user", "parts": [{"text": prompt}]}],
        "generationConfig": {
            "temperature": 0.4,
            "maxOutputTokens": 1200,
        },
    }
    data = _post_json(url, payload, api_key)
    try:
        return data["candidates"][0]["content"]["parts"][0]["text"].strip()
    except (KeyError, IndexError, TypeError) as exc:
        raise RuntimeError("Unexpected Gemini response shape") from exc


def _fallback(message: str, party_size: int, budget: float, dietary: str, context: list[dict[str, Any]]) -> str:
    """Simple, dependency-free recommendation used when Gemini is unavailable."""
    haystack = f"{message} {dietary}".lower()
    candidates = list(context) or rag._load_knowledge()
    scored: list[tuple[float, dict[str, Any]]] = []
    for item in candidates:
        text = f"{item.get('title', '')} {item.get('content', '')} {' '.join(item.get('tags', []))}".lower()
        score = 0.0
        for word in haystack.replace(",", " ").split():
            if len(word) > 2 and word in text:
                score += 1
        if budget and float(item.get("price") or 0) > budget:
            score -= 0.5
        if dietary and any(word in dietary.lower() for word in ("chay", "vegetarian", "khong deu", "không đậu")):
            if any(word in text for word in ("đậu hũ", "chay", "vegetarian", "nấm")):
                score += 1
        scored.append((score, item))
    scored.sort(key=lambda pair: pair[0], reverse=True)

    picks = [item for score, item in scored if score > 0][:3]
    if not picks:
        picks = [item for _, item in scored[:2]]

    if not picks:
        return "Chưa có món nào phù hợp. Bạn vui lòng nói rõ món ăn, ngân sách hoặc hạn chế dị ứng."

    lines = [f"Với {party_size} khách và ngân sách {int(budget):,} VND, mình gợi ý:"]
    for item in picks:
        lines.append(f"- {item.get('title')}: {int(item.get('price') or 0):,} VND — {item.get('content', '')[:180]}")
    lines.append("Bạn có thể thêm món khai vị hoặc đồ uống; nhắn tôi để điều chỉnh theo dị ứng/khẩu vị.")
    return "\n".join(lines)


def recommend(
    message: str,
    party_size: int = 2,
    budget: float = 0,
    dietary: str = "",
    conversation_id: int | None = None,
) -> dict[str, Any]:
    started = time.perf_counter()
    context = rag.retrieve(message, top_k=3)
    prompt = (
        "Bạn là trợ lý tư vấn thực đơn của nhà hàng. Hãy gợi ý 1-3 món hoặc combo phù hợp với khách, "
                "ghi rõ tên món/combo, giá và lý do phù hợp. Không khẳng định y tế; nhắc khách kiểm tra dị ứng.\n\n"
        f"Khách: {message}\n"
        f"Số khách: {party_size}\n"
        f"Ngân sách: {int(budget):,} VND\n"
        f"Hạn chế/điều kiện: {dietary or 'không'}\n\n"
        "Gợi ý thực đơn:\n"
        + "\n".join(
            f"- {item.get('title')} ({int(item.get('price') or 0):,} VND): {item.get('content', '')}"
            for item in context
        )
    )

    api_key = os.getenv("GEMINI_API_KEY", "").strip()
    if api_key:
        try:
            answer = _generate(prompt, api_key)
            return {
                "success": True,
                "answer": answer,
                "model": _MODEL,
                "fallback": False,
                "latency_ms": int((time.perf_counter() - started) * 1000),
                "prompt_tokens": None,
                "response_tokens": None,
            }
        except Exception as exc:
            logger.warning("Gemini request failed: %s", exc)

    answer = _fallback(message, party_size, budget, dietary, context)
    return {
        "success": True,
        "answer": answer,
        "model": "fallback-rule-based",
        "fallback": True,
        "latency_ms": int((time.perf_counter() - started) * 1000),
        "prompt_tokens": None,
        "response_tokens": None,
    }
