import asyncio
import hmac
import json
import os
import re
import time
from collections import defaultdict
from typing import Any, Optional
from urllib.parse import urlparse

import httpx
from fastapi import FastAPI, Header, HTTPException, Request, Response
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import StreamingResponse
from pydantic import BaseModel

app = FastAPI(title="HookChronicle Python Async Engine", version="1.2.0")
app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://127.0.0.1:8000", "http://localhost:8000"],
    allow_methods=["GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"],
    allow_headers=["*"],
)

INTERNAL_SECRET = os.getenv("HOOKCHRONICLE_INTERNAL_SECRET", "hookchronicle-dev-secret")
LARAVEL_URL = os.getenv("LARAVEL_APP_URL", "http://127.0.0.1:8000").rstrip("/")

# In-memory SSE subscriber queues per project slug
sse_subscribers: dict[str, set[asyncio.Queue]] = defaultdict(set)


async def broadcast_event(slug: str, payload: dict[str, Any]) -> None:
    queues = list(sse_subscribers.get(slug, set()))
    for q in queues:
        await q.put(payload)


class ReplayPayload(BaseModel):
    target_url: str
    method: str = "POST"
    headers: dict[str, Any] = {}
    body_raw: Optional[str] = None


class StressPayload(ReplayPayload):
    count: int = 10


def verify_secret(secret: Optional[str]) -> None:
    if not secret or not hmac.compare_digest(secret, INTERNAL_SECRET):
        raise HTTPException(status_code=401, detail="Invalid internal secret")


SLUG_RE = re.compile(r"^[a-zA-Z0-9_-]{1,100}$")


def validate_slug(slug: str) -> str:
    if not SLUG_RE.match(slug):
        raise HTTPException(status_code=400, detail="Invalid project slug")
    return slug


def validate_target_url(url: str) -> None:
    parsed = urlparse(url)
    host = (parsed.hostname or "").lower()
    if parsed.scheme not in ("http", "https") or not host:
        raise HTTPException(status_code=422, detail="Target URL must use http or https")
    if host == "0.0.0.0" or host.startswith("169.254.") or host == "metadata.google.internal":
        raise HTTPException(status_code=422, detail="Blocked target host")


def clean_headers(headers: dict[str, Any]) -> dict[str, str]:
    skip = {"host", "content-length"}
    return {
        str(k): str(v)
        for k, v in headers.items()
        if str(k).lower() not in skip
    }


async def forward_once(client: httpx.AsyncClient, payload: ReplayPayload) -> dict[str, Any]:
    validate_target_url(payload.target_url)
    start = time.perf_counter()
    try:
        res = await client.request(
            method=payload.method.upper(),
            url=payload.target_url,
            headers=clean_headers(payload.headers),
            content=payload.body_raw or "",
        )
        latency_ms = round((time.perf_counter() - start) * 1000, 2)
        return {
            "status_code": res.status_code,
            "headers": dict(res.headers),
            "body_raw": res.text,
            "latency_ms": latency_ms,
            "error_message": None,
        }
    except Exception as exc:
        latency_ms = round((time.perf_counter() - start) * 1000, 2)
        return {
            "status_code": None,
            "headers": {},
            "body_raw": None,
            "latency_ms": latency_ms,
            "error_message": str(exc),
        }


@app.get("/health")
async def health() -> dict[str, Any]:
    return {"status": "ok", "engine": "python-3.13-fastapi", "sse": True}


@app.get("/stream/{slug}")
async def stream_events(slug: str, request: Request) -> StreamingResponse:
    validate_slug(slug)
    queue: asyncio.Queue = asyncio.Queue()
    sse_subscribers[slug].add(queue)

    async def event_generator():
        try:
            yield f"event: connected\ndata: {json.dumps({'slug': slug})}\n\n"
            while True:
                if await request.is_disconnected():
                    break
                try:
                    data = await asyncio.wait_for(queue.get(), timeout=20.0)
                    yield f"event: update\ndata: {json.dumps(data)}\n\n"
                except asyncio.TimeoutError:
                    yield ": keepalive\n\n"
        finally:
            sse_subscribers[slug].discard(queue)

    return StreamingResponse(
        event_generator(),
        media_type="text/event-stream",
        headers={
            "Cache-Control": "no-cache",
            "Connection": "keep-alive",
            "X-Accel-Buffering": "no",
        },
    )


@app.post("/internal/notify/{slug}")
async def notify_slug(
    slug: str,
    x_internal_secret: Optional[str] = Header(default=None),
) -> dict[str, Any]:
    verify_secret(x_internal_secret)
    validate_slug(slug)
    await broadcast_event(slug, {"type": "refresh", "slug": slug})
    return {"notified": True}


@app.api_route("/ingest/{slug}", methods=["GET", "POST", "PUT", "PATCH", "DELETE"])
async def ingest(slug: str, request: Request) -> Response:
    validate_slug(slug)
    body_bytes = await request.body()
    if len(body_bytes) > 2 * 1024 * 1024:
        raise HTTPException(status_code=413, detail="Payload exceeds 2MB limit")

    body_raw = body_bytes.decode("utf-8", errors="replace") if body_bytes else ""
    headers = dict(request.headers)
    query_params = dict(request.query_params)
    source_ip = request.client.host if request.client else None

    async with httpx.AsyncClient(timeout=10.0, trust_env=False) as client:
        cfg_res = await client.get(
            f"{LARAVEL_URL}/api/internal/projects/{slug}",
            headers={"X-Internal-Secret": INTERNAL_SECRET},
        )
        if cfg_res.status_code != 200:
            raise HTTPException(status_code=404, detail="Webhook endpoint not found or inactive")

        cfg = cfg_res.json()
        mode = cfg.get("mode", "capture_only")
        target_url = cfg.get("target_url")

        if mode == "proxy_forward" and target_url:
            run_result = await forward_once(
                client,
                ReplayPayload(
                    target_url=target_url,
                    method=request.method,
                    headers=headers,
                    body_raw=body_raw,
                ),
            )
            run_result["target_url"] = target_url
        else:
            run_result = {
                "target_url": "capture-only",
                "status_code": 200,
                "headers": {"content-type": "application/json"},
                "body_raw": '{"captured": true, "mode": "capture_only"}',
                "latency_ms": 1.0,
                "error_message": None,
            }

        await client.post(
            f"{LARAVEL_URL}/api/internal/ingest/{slug}",
            headers={"X-Internal-Secret": INTERNAL_SECRET},
            json={
                "method": request.method,
                "path": str(request.url.path),
                "query_params": query_params,
                "headers": headers,
                "body_raw": body_raw,
                "source_ip": source_ip,
                "run": run_result,
            },
        )

    # Instant SSE push to all connected dashboard clients (<100ms!)
    await broadcast_event(slug, {"type": "ingested", "slug": slug})

    status = run_result["status_code"] or 502
    resp_body = run_result["body_raw"] or (run_result["error_message"] or "")
    return Response(
        content=resp_body,
        status_code=status,
        media_type=run_result["headers"].get("content-type", "application/json"),
    )


@app.post("/internal/replay")
async def replay(
    payload: ReplayPayload,
    x_internal_secret: Optional[str] = Header(default=None),
) -> dict[str, Any]:
    verify_secret(x_internal_secret)
    validate_slug(slug)
    async with httpx.AsyncClient(timeout=10.0, trust_env=False) as client:
        return await forward_once(client, payload)


@app.post("/internal/stress-replay")
async def stress_replay(
    payload: StressPayload,
    x_internal_secret: Optional[str] = Header(default=None),
) -> dict[str, Any]:
    verify_secret(x_internal_secret)
    validate_slug(slug)
    count = max(2, min(20, payload.count))

    async with httpx.AsyncClient(timeout=10.0, trust_env=False) as client:
        tasks = [forward_once(client, payload) for _ in range(count)]
        runs = await asyncio.gather(*tasks)

    latencies = [r["latency_ms"] for r in runs if r["latency_ms"] is not None]
    status_counts: dict[str, int] = {}
    bodies = set()
    for r in runs:
        key = str(r["status_code"] if r["status_code"] is not None else "ERR")
        status_counts[key] = status_counts.get(key, 0) + 1
        bodies.add(r["body_raw"])

    return {
        "engine": "python-fastapi-async",
        "count": count,
        "runs": runs,
        "status_counts": status_counts,
        "avg_latency_ms": round(sum(latencies) / len(latencies), 2) if latencies else 0,
        "min_latency_ms": round(min(latencies), 2) if latencies else 0,
        "max_latency_ms": round(max(latencies), 2) if latencies else 0,
        "is_idempotent": len(bodies) <= 1 and "ERR" not in status_counts,
    }
