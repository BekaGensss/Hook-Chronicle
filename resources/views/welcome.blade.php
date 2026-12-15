<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HookChronicle — Webhook Time-Machine &amp; Inspector</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          },
        },
      },
    };
  </script>

  <style>
    html, body {
      background-color: #FAFAFB;
      color: #09090B;
      -webkit-font-smoothing: antialiased;
    }

    .hairline-grid {
      background-image:
        linear-gradient(to right, rgba(9, 9, 11, 0.035) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(9, 9, 11, 0.035) 1px, transparent 1px);
      background-size: 48px 48px;
      mask-image: radial-gradient(ellipse 80% 65% at 50% 25%, #000 35%, transparent 100%);
      -webkit-mask-image: radial-gradient(ellipse 80% 65% at 50% 25%, #000 35%, transparent 100%);
    }

    .app-window {
      box-shadow:
        0 1px 2px rgba(9, 9, 11, 0.04),
        0 12px 32px -8px rgba(9, 9, 11, 0.08),
        0 32px 64px -16px rgba(9, 9, 11, 0.06);
    }
  </style>
  @include('partials.theme-head')
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-zinc-900 selection:text-white">

  <!-- Subtle architectural grid backdrop -->
  <div class="fixed inset-0 hairline-grid pointer-events-none z-0"></div>

  <!-- Clean Minimal Header -->
  <header class="sticky top-0 z-40 bg-[#FAFAFB]/85 backdrop-blur-md border-b border-zinc-200/70">
    <div class="max-w-6xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2.5">
        @include('partials.theme-toggle')
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-zinc-950 font-semibold tracking-tight text-[15px]">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-zinc-950">
            <rect x="2.5" y="2.5" width="19" height="19" rx="5" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8 12.5L10.8 15.2L16.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>HookChronicle</span>
        </a>
      </div>

      <div class="flex items-center gap-2">
        @auth
          <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-[13px] font-medium text-zinc-700 hover:text-zinc-950 hover:bg-zinc-100 transition-colors">
            Dashboard
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-zinc-950 text-white text-[13px] font-medium hover:bg-zinc-800 transition-colors cursor-pointer">
              Logout
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-[13px] font-medium text-zinc-600 hover:text-zinc-950 hover:bg-zinc-100 transition-colors">
            Login
          </a>
          <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg bg-zinc-950 text-white text-[13px] font-medium hover:bg-zinc-800 transition-colors">
            Register
          </a>
        @endauth
        <div id="jakarta-clock" class="hidden sm:inline-flex items-center px-2.5 py-1.5 rounded-lg border border-zinc-200/80 bg-white/80 text-[12px] font-mono text-zinc-600 tabular-nums" title="Waktu Indonesia Barat (Asia/Jakarta)">
          <span id="jakarta-clock-text">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d M Y · H:i:s') }} WIB</span>
        </div>
      </div>
    </div>
  </header>

  <main class="relative z-10 flex-1">
    <!-- Hero -->
    <section class="max-w-6xl mx-auto px-4 sm:px-8 pt-10 sm:pt-24 pb-12 sm:pb-16">
      <div class="max-w-2xl">
        <p class="text-[11px] sm:text-[12px] font-mono text-zinc-500 uppercase tracking-wider mb-3 sm:mb-4">
          Local-First Webhook Debugger
        </p>
        <h1 class="text-3xl sm:text-[3.25rem] font-bold tracking-[-0.035em] leading-[1.12] sm:leading-[1.08] text-zinc-950 mb-4 sm:mb-5">
          Debug webhook lokal tanpa kehilangan satu event pun.
        </h1>
        <p class="text-[15px] sm:text-[17px] text-zinc-600 leading-relaxed mb-7 sm:mb-8">
          Tangkap setiap request yang masuk ke localhost, ubah payload-nya, putar ulang kapan saja, dan bandingkan respons sebelum dan sesudah perbaikan kode.
        </p>
        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
          @auth
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-lg bg-zinc-950 text-white text-sm font-medium hover:bg-zinc-800 transition-colors text-center">
              Buka Dashboard
            </a>
          @else
            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg bg-zinc-950 text-white text-sm font-medium hover:bg-zinc-800 transition-colors text-center">
              Request Akun
            </a>
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg bg-white border border-zinc-200 text-zinc-800 text-sm font-medium hover:border-zinc-300 hover:bg-zinc-50 transition-colors text-center">
              Masuk
            </a>
          @endauth
        </div>
      </div>

      <!-- Interactive Product Preview Window (Real UI Craft, Zero Fluff) -->
      <div class="mt-14 app-window bg-white rounded-2xl border border-zinc-200/90 overflow-hidden">
        <!-- Window Chrome -->
        <div class="px-4 sm:px-5 py-3 bg-zinc-50/80 border-b border-zinc-200/80 flex items-center justify-between gap-4">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-zinc-300"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-zinc-300"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-zinc-300"></span>
            <span class="ml-3 text-xs font-mono text-zinc-500">POST /ingest/midtrans-callback</span>
          </div>
          <div class="flex items-center gap-2 text-[11px] font-mono">
            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200/80">200 OK</span>
            <span class="text-zinc-400">14 ms</span>
          </div>
        </div>

        <!-- Split Inspector -->
        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-zinc-200/80">
          <!-- Left: Event Stream -->
          <div class="lg:col-span-4 p-4 space-y-1.5 bg-zinc-50/40">
            <div class="text-[11px] font-mono text-zinc-400 uppercase tracking-wider px-2 pb-1.5">
              Recent Events
            </div>
            <button data-tab="payload" class="ev-row w-full text-left px-3 py-2.5 rounded-lg bg-white border border-zinc-200 shadow-2xs transition-all cursor-pointer">
              <div class="flex items-center justify-between text-xs font-mono mb-0.5">
                <span class="font-semibold text-zinc-900">POST /payment</span>
                <span class="text-emerald-600">200</span>
              </div>
              <div class="text-[11px] text-zinc-500">Replay #2 · 14ms · barusan</div>
            </button>

            <button data-tab="diff" class="ev-row w-full text-left px-3 py-2.5 rounded-lg hover:bg-white border border-transparent hover:border-zinc-200 transition-all cursor-pointer">
              <div class="flex items-center justify-between text-xs font-mono mb-0.5">
                <span class="font-semibold text-zinc-700">POST /payment</span>
                <span class="text-rose-600">500</span>
              </div>
              <div class="text-[11px] text-zinc-500">Run #1 · 418ms · 2m lalu</div>
            </button>

            <button data-tab="curl" class="ev-row w-full text-left px-3 py-2.5 rounded-lg hover:bg-white border border-transparent hover:border-zinc-200 transition-all cursor-pointer">
              <div class="flex items-center justify-between text-xs font-mono mb-0.5">
                <span class="font-semibold text-zinc-700">POST /github/push</span>
                <span class="text-amber-600">DRIFT</span>
              </div>
              <div class="text-[11px] text-zinc-500">Schema berubah · 5m lalu</div>
            </button>
          </div>

          <!-- Right: Code / Diff View -->
          <div class="lg:col-span-8 p-4 sm:p-6 min-w-0">
            <div class="flex items-center gap-2 border-b border-zinc-200/80 pb-3 mb-4 overflow-x-auto no-scrollbar">
              <button data-tab="payload" class="tab-btn px-3 py-1 rounded-md text-xs font-medium bg-zinc-950 text-white cursor-pointer shrink-0">Payload</button>
              <button data-tab="diff" class="tab-btn px-3 py-1 rounded-md text-xs font-medium text-zinc-600 hover:text-zinc-950 cursor-pointer shrink-0">Response Diff</button>
              <button data-tab="curl" class="tab-btn px-3 py-1 rounded-md text-xs font-medium text-zinc-600 hover:text-zinc-950 cursor-pointer shrink-0">Export cURL</button>
            </div>

            <pre id="code-view" class="font-mono text-xs sm:text-[13px] leading-relaxed text-zinc-800 overflow-x-auto">{
  "order_id": "INV-2026-0091",
  "transaction_status": "settlement",
  "gross_amount": 150000,
  "payment_type": "qris",
  "signature_verified": true
}</pre>
          </div>
        </div>
      </div>
    </section>

    <!-- 3-Column Feature Strip (Clean Hairline Typography) -->
    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-14 border-t border-zinc-200/80">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        <div>
          <span class="text-xs font-mono text-zinc-400">01</span>
          <h2 class="text-base font-semibold text-zinc-950 mt-1 mb-2">Capture Otomatis</h2>
          <p class="text-sm text-zinc-600 leading-relaxed">
            Setiap method, header, query parameter, dan raw body disimpan rapi ke MySQL tanpa hilang saat server lokal error.
          </p>
        </div>
        <div>
          <span class="text-xs font-mono text-zinc-400">02</span>
          <h2 class="text-base font-semibold text-zinc-950 mt-1 mb-2">Edit &amp; Replay</h2>
          <p class="text-sm text-zinc-600 leading-relaxed">
            Ubah isi JSON atau header lalu tembak ulang ke endpoint lokalmu—atau jalankan batch paralel untuk uji idempotency.
          </p>
        </div>
        <div>
          <span class="text-xs font-mono text-zinc-400">03</span>
          <h2 class="text-base font-semibold text-zinc-950 mt-1 mb-2">Response Diff &amp; Drift</h2>
          <p class="text-sm text-zinc-600 leading-relaxed">
            Bandingkan respons sebelum dan sesudah perbaikan kode, lengkap dengan deteksi otomatis jika tipe data JSON berubah.
          </p>
        </div>
      </div>
    </section>
  </main>

  <!-- Clean Footer -->
  <footer class="relative z-10 border-t border-zinc-200/80 bg-white/60">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
      <span>© {{ date('Y') }} HookChronicle</span>
      <div class="flex items-center gap-5">
        <a href="{{ route('login') }}" class="hover:text-zinc-900 transition-colors">Login</a>
        <a href="{{ route('register') }}" class="hover:text-zinc-900 transition-colors">Register</a>
      </div>
    </div>
  </footer>

  <script>
    const snippets = {
      payload: `{
  "order_id": "INV-2026-0091",
  "transaction_status": "settlement",
  "gross_amount": 150000,
  "payment_type": "qris",
  "signature_verified": true
}`,
      diff: `--- Run #1 (500 Error · 418ms)
+++ Run #2 (200 OK    · 14ms)

- "status": 500
+ "status": 200
- "error": "Undefined array key 'signature_key'"
+ "settled": true`,
      curl: `curl -X POST http://127.0.0.1:8000/api/webhook \\
  -H "Content-Type: application/json" \\
  -H "X-Signature: sha256=9f86d081884c7d65" \\
  -d '{"order_id":"INV-2026-0091","gross_amount":150000}'`,
    };

    const codeView = document.getElementById('code-view');
    const tabBtns = document.querySelectorAll('.tab-btn');

    function setTab(key) {
      codeView.textContent = snippets[key];
      tabBtns.forEach((btn) => {
        if (btn.dataset.tab === key) {
          btn.classList.add('bg-zinc-950', 'text-white');
          btn.classList.remove('text-zinc-600');
        } else {
          btn.classList.remove('bg-zinc-950', 'text-white');
          btn.classList.add('text-zinc-600');
        }
      });
    }

    document.querySelectorAll('[data-tab]').forEach((el) => {
      el.addEventListener('click', () => setTab(el.dataset.tab));
    });

    (function initJakartaClock() {
      const clockEl = document.getElementById('jakarta-clock-text');
      if (!clockEl) return;

      const serverStartMs = {{ now('Asia/Jakarta')->valueOf() }};
      const clientStartMs = Date.now();

      const dateFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: '2-digit',
        month: 'short',
        year: 'numeric',
      });

      const timeFormatter = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
      });

      function updateClock() {
        const now = new Date(serverStartMs + (Date.now() - clientStartMs));
        clockEl.textContent = `${dateFormatter.format(now)} · ${timeFormatter.format(now)} WIB`;
      }

      updateClock();
      setInterval(updateClock, 1000);
    })();
  </script>
</body>
</html>
