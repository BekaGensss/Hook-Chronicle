<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>HookChronicle — Workspace</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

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
  @include('partials.theme-head')
</head>
<body class="bg-[#F4F5F8] text-zinc-950 min-h-screen md:h-screen flex flex-col md:flex-row md:overflow-hidden antialiased">

  <!-- Mobile Backdrop for Sidebar -->
  <div id="sidebar-backdrop" class="fixed inset-0 bg-zinc-950/35 z-30 hidden md:hidden transition-opacity"></div>

  <!-- ======================================================================= -->
  <!-- DEDICATED LEFT APP NAVIGATION SIDEBAR (Smooth Mini-Icon Mode!) -->
  <!-- ======================================================================= -->
  <aside id="app-sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 md:w-64 bg-white border-r border-zinc-200/90 flex flex-col justify-between shrink-0 transition-all duration-300 ease-in-out -translate-x-full md:translate-x-0 overflow-hidden">
    <div class="w-full">
      <!-- Brand -->
      <div id="brand-header" class="h-14 px-5 border-b border-zinc-200/80 flex items-center justify-between transition-all">
        <div class="flex items-center gap-2">
          <span class="nav-text shrink-0">@include('partials.theme-toggle')</span>
          <a href="{{ route('home') }}" title="HookChronicle" class="flex items-center gap-2 font-semibold text-zinc-950 text-sm tracking-tight">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="shrink-0">
              <rect x="2.5" y="2.5" width="19" height="19" rx="5" stroke="currentColor" stroke-width="1.8"/>
              <path d="M8 12.5L10.8 15.2L16.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="nav-text whitespace-nowrap">HookChronicle</span>
          </a>
        </div>
        <span class="nav-text text-[10px] font-mono px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">v1.0</span>
      </div>

      <!-- Navigation Links -->
      <nav class="p-3 flex flex-col gap-1.5">
        <button data-nav="inspector" title="Live Inspector" class="app-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold bg-zinc-950 text-white transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          <span class="nav-text whitespace-nowrap">Live Inspector</span>
        </button>

        <button data-nav="projects" title="Projects & Endpoints" class="app-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
          <span class="nav-text whitespace-nowrap">Projects &amp; Endpoints</span>
        </button>

        <button data-nav="tester" title="Test Simulator" class="app-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span class="nav-text whitespace-nowrap">Test Simulator</span>
        </button>

        <button data-nav="apikeys" title="API Key AI" class="app-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
          <span class="nav-text whitespace-nowrap">API Key AI</span>
        </button>

        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" title="Admin Panel" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span class="nav-text whitespace-nowrap">Admin Panel</span>
          </a>
        @endif
      </nav>
    </div>

    <!-- Bottom User Account Card -->
    <div class="w-full p-3 border-t border-zinc-200/80">
      <div id="user-card" class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80 flex items-center justify-between gap-2 transition-all">
        <div class="nav-text min-w-0">
          <div class="text-xs font-semibold text-zinc-900 truncate">{{ auth()->user()->name }}</div>
          <div class="text-[10px] font-mono text-zinc-500 truncate">{{ auth()->user()->email }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
          @csrf
          <button type="submit" title="Logout" class="p-1.5 rounded-lg text-zinc-500 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer flex items-center justify-center">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- ======================================================================= -->
  <!-- RIGHT MAIN WORKSPACE -->
  <!-- ======================================================================= -->
  <div class="flex-1 flex flex-col min-w-0 min-h-0 pb-20 md:pb-0">

    <!-- Top Context Bar with Smooth Hamburger Toggle -->
    <header class="h-14 bg-white border-b border-zinc-200/90 px-3 sm:px-6 flex items-center justify-between gap-2 sm:gap-3 shrink-0 sticky top-0 z-20 md:static">
      <div class="flex items-center gap-2 min-w-0 flex-1">
        <!-- Mobile Brand + Theme Toggle (disamping kiri ceklis) -->
        <div class="flex md:hidden items-center gap-1.5 shrink-0">
          @include('partials.theme-toggle')
          <a href="{{ route('home') }}" title="HookChronicle" class="text-zinc-950 flex items-center">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2.5" y="2.5" width="19" height="19" rx="5" stroke="currentColor" stroke-width="1.8"/>
              <path d="M8 12.5L10.8 15.2L16.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>

        <!-- Hamburger Icon Buka/Tutup Sidebar (Desktop) -->
        <button id="btn-toggle-sidebar" title="Buka / Tutup Navigasi" class="hidden md:inline-flex p-2 rounded-lg border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 hover:text-zinc-950 transition-colors cursor-pointer shrink-0">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
        </button>

        <select id="project-selector" class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-zinc-50 border border-zinc-200 text-xs font-semibold text-zinc-900 outline-none focus:border-indigo-500 min-w-0 flex-1 max-w-[165px] sm:max-w-xs truncate">
          @foreach($projects as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
          @endforeach
        </select>

        <button id="btn-copy-ingest-top" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200/80 text-[11px] font-mono text-zinc-700 transition-colors cursor-pointer">
          <span id="top-ingest-label" class="truncate max-w-[200px]"></span>
          <span class="text-indigo-600 font-semibold">Copy</span>
        </button>
      </div>

      <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        <span class="inline-flex items-center gap-1.5 px-2 sm:px-2.5 py-1 rounded-full text-[11px] font-mono border border-zinc-200 bg-zinc-50 text-zinc-600">
          <span class="w-2 h-2 rounded-full bg-amber-400" id="engine-dot"></span>
          <span id="engine-text" class="hidden sm:inline">Checking...</span>
        </span>
        @if($permissions['can_create_project'])
          <button id="btn-open-new-project" class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition-colors cursor-pointer whitespace-nowrap">
            + Project
          </button>
        @endif
      </div>
    </header>

    <!-- Mobile Sub-Bar: Endpoint URL + Logout -->
    <div class="md:hidden bg-zinc-50 border-b border-zinc-200/80 px-3 py-2 flex items-center justify-between gap-2">
      <button id="btn-copy-ingest-mobile" class="flex-1 min-w-0 flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 text-[11px] font-mono text-zinc-700 cursor-pointer">
        <span id="mobile-ingest-label" class="truncate"></span>
        <span class="text-indigo-600 font-semibold shrink-0">Copy</span>
      </button>
      <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit" title="Logout" class="p-2 rounded-lg bg-white border border-zinc-200 text-zinc-500 hover:text-rose-600 flex items-center justify-center cursor-pointer">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </form>
    </div>

    <!-- CONTENT VIEW 1: LIVE INSPECTOR (Observability Bar + 2-Pane Split / Mobile Master-Detail) -->
    <div id="view-inspector" class="app-view flex-1 p-3 sm:p-4 flex flex-col gap-3 min-h-0 md:overflow-hidden">

      <!-- Observability Summary Bar -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3 shrink-0">
        <div class="bg-white rounded-xl border border-zinc-200/90 px-3 sm:px-4 py-2 sm:py-2.5 flex items-center justify-between gap-2">
          <span class="text-[10px] sm:text-[11px] font-mono text-zinc-400">EVENTS</span>
          <span id="metric-total" class="text-xs sm:text-sm font-bold font-mono text-zinc-950">0</span>
        </div>
        <div class="bg-white rounded-xl border border-zinc-200/90 px-3 sm:px-4 py-2 sm:py-2.5 flex items-center justify-between gap-2">
          <span class="text-[10px] sm:text-[11px] font-mono text-zinc-400">SUCCESS</span>
          <span id="metric-success" class="text-xs sm:text-sm font-bold font-mono text-emerald-600">100%</span>
        </div>
        <div class="bg-white rounded-xl border border-zinc-200/90 px-3 sm:px-4 py-2 sm:py-2.5 flex items-center justify-between gap-2">
          <span class="text-[10px] sm:text-[11px] font-mono text-zinc-400">LATENCY</span>
          <span id="metric-latency" class="text-xs sm:text-sm font-bold font-mono text-indigo-600">0 ms</span>
        </div>
        <div class="bg-white rounded-xl border border-zinc-200/90 px-3 sm:px-4 py-2 sm:py-2.5 flex items-center justify-between gap-2">
          <span class="text-[10px] sm:text-[11px] font-mono text-zinc-400">5XX/DRIFT</span>
          <span id="metric-issues" class="text-xs sm:text-sm font-bold font-mono text-amber-600">0 / 0</span>
        </div>
      </div>

      <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 gap-4 min-h-0 md:overflow-hidden">

      <!-- Left Card: Live Event Stream -->
      <section id="pane-stream" class="lg:col-span-5 bg-white rounded-2xl border border-zinc-200/90 shadow-xs flex flex-col min-h-[380px] md:min-h-[280px] overflow-hidden">
        <div class="p-4 border-b border-zinc-200/80 space-y-3">
          <!-- Row 1: Title + SSE Badge -->
          <div class="flex items-center justify-between gap-2">
            <h2 class="text-sm font-bold text-zinc-900 tracking-tight">Live Event Stream</h2>
            <span id="sse-badge" class="text-[11px] font-mono font-semibold px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600">SSE...</span>
          </div>

          <!-- Row 2: Clean Action Pill Buttons -->
          <div class="flex flex-wrap items-center gap-2">
            @if($permissions['can_replay'])
              <button id="btn-replay-failed" title="Replay semua event 5xx/ERR" class="px-2.5 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium hover:bg-amber-100 transition-colors cursor-pointer">
                ↻ Replay 5xx
              </button>
            @endif
            @if($permissions['can_delete_events'])
              <button id="btn-delete-all-events" class="px-2.5 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium hover:bg-rose-100 transition-colors cursor-pointer">
                Hapus Semua
              </button>
            @endif
            <button id="btn-refresh-events" class="px-2.5 py-1.5 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-medium hover:bg-indigo-100 transition-colors cursor-pointer ml-auto">
              Refresh
            </button>
          </div>

          <input id="filter-search" type="text" placeholder="Cari path atau isi JSON..." class="w-full px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200 text-xs outline-none focus:border-indigo-500" />
          <div class="flex items-center gap-2 text-xs">
            <select id="filter-status" class="flex-1 px-2.5 py-1.5 rounded-lg border border-zinc-200 bg-white text-zinc-700 outline-none">
              <option value="">Semua Status</option>
              <option value="2xx">2xx OK</option>
              <option value="4xx">4xx Client</option>
              <option value="5xx">5xx Error</option>
            </select>
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 bg-white text-zinc-700 cursor-pointer">
              <input id="filter-drift" type="checkbox" class="rounded" />
              <span>Drift Only</span>
            </label>
          </div>
        </div>

        <div id="event-stream-list" class="flex-1 overflow-y-auto p-3.5 space-y-2.5">
          <div class="text-center py-12 text-xs text-zinc-400">Memuat event...</div>
        </div>
      </section>

      <!-- Right Card: Detail Inspector (5 Tabs + Mobile Back Button) -->
      <section id="pane-detail" class="hidden lg:flex lg:col-span-7 bg-white rounded-2xl border border-zinc-200/90 shadow-xs flex-col min-h-[360px] overflow-hidden">
        <div class="lg:hidden px-3 py-2 border-b border-zinc-200/80 flex items-center justify-between bg-zinc-50">
          <button id="btn-mobile-back-stream" type="button" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 text-xs font-semibold text-zinc-800 cursor-pointer">
            ← Kembali ke Stream
          </button>
          <span class="text-[11px] font-mono text-zinc-400">Detail Event</span>
        </div>
        <div class="border-b border-zinc-200/80 px-3 sm:px-4 pt-2 flex items-center justify-between gap-2 flex-wrap">
          <div class="flex items-center gap-1 overflow-x-auto no-scrollbar w-full sm:w-auto">
            <button data-tab="request" class="inspector-tab px-3 py-2.5 text-xs font-semibold border-b-2 border-indigo-600 text-indigo-600 cursor-pointer shrink-0">Request</button>
            <button data-tab="runs" class="inspector-tab px-3 py-2.5 text-xs font-medium border-b-2 border-transparent text-zinc-500 hover:text-zinc-900 cursor-pointer shrink-0">Response &amp; Runs</button>
            <button data-tab="diff" class="inspector-tab px-3 py-2.5 text-xs font-medium border-b-2 border-transparent text-zinc-500 hover:text-zinc-900 cursor-pointer shrink-0">Diff Viewer</button>
            <button data-tab="stress" class="inspector-tab px-3 py-2.5 text-xs font-medium border-b-2 border-transparent text-zinc-500 hover:text-zinc-900 cursor-pointer shrink-0">Stress Test</button>
            <button data-tab="schema" class="inspector-tab px-3 py-2.5 text-xs font-medium border-b-2 border-transparent text-zinc-500 hover:text-zinc-900 cursor-pointer shrink-0">Schema &amp; Diagnostics</button>
          </div>
          <div class="flex items-center gap-2 mb-1.5">
            @if($permissions['can_delete_events'])
              <button id="btn-delete-active-event" class="hidden px-2.5 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-medium hover:bg-rose-50 cursor-pointer">
                Hapus
              </button>
            @endif
            <button id="btn-top-analyze-ai" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-zinc-950 text-white text-xs font-semibold hover:bg-indigo-600 cursor-pointer">
              <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2"/></svg>
              <span>Analyze AI</span>
            </button>
            <button id="btn-quick-replay" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 cursor-pointer disabled:opacity-40" disabled>
              ↻ Quick Replay
            </button>
          </div>
        </div>

        <!-- Empty State -->
        <div id="inspector-empty" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
          <p class="text-sm font-semibold text-zinc-800 mb-1">Pilih event di sebelah kiri</p>
          <p class="text-xs text-zinc-500 max-w-sm mb-4">Atau buka menu <strong>Test Simulator</strong> di navigasi kiri untuk mengirim webhook uji coba dalam 1 klik.</p>
          <button onclick="switchNav('tester')" class="px-4 py-2 rounded-lg bg-zinc-950 text-white text-xs font-medium hover:bg-indigo-600 transition-colors cursor-pointer">
            Buka Test Simulator →
          </button>
        </div>

        <!-- Inspector Body -->
        <div id="inspector-content" class="hidden flex-1 overflow-y-auto p-5 space-y-5">

          <!-- TAB 1: REQUEST -->
          <div id="tab-request" class="tab-panel space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-zinc-200/80">
              <div class="flex items-center gap-2 font-mono text-xs">
                <span id="req-method" class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold">POST</span>
                <span id="req-path" class="font-semibold text-zinc-900"></span>
                <span id="req-ip" class="text-zinc-400"></span>
              </div>
              <div class="flex flex-wrap items-center gap-1.5">
                <button id="btn-toggle-mask" class="px-2.5 py-1 rounded-lg border border-zinc-200 text-[11px] font-medium hover:bg-zinc-50 cursor-pointer">Reveal Secrets</button>
                <button id="btn-copy-curl" class="px-2.5 py-1 rounded-lg bg-zinc-950 text-white text-[11px] font-medium hover:bg-indigo-600 cursor-pointer">Copy cURL</button>
                <button id="btn-export-phpunit" class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-800 text-[11px] font-mono hover:bg-zinc-100 cursor-pointer">PHPUnit</button>
                <button id="btn-export-pytest" class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-800 text-[11px] font-mono hover:bg-zinc-100 cursor-pointer">Pytest</button>
              </div>
            </div>

            <div>
              <h3 class="text-xs font-semibold text-zinc-700 mb-2">Headers</h3>
              <div id="req-headers" class="rounded-xl border border-zinc-200 bg-zinc-50 divide-y divide-zinc-200 text-xs font-mono"></div>
            </div>

            <div>
              <div class="flex items-center justify-between mb-2">
                <h3 class="text-xs font-semibold text-zinc-700">Request Body</h3>
                <button id="btn-copy-json" class="text-[11px] font-mono text-indigo-600 hover:underline cursor-pointer">Copy JSON</button>
              </div>
              <pre id="req-body" class="p-4 rounded-xl bg-zinc-950 text-zinc-100 font-mono text-xs overflow-x-auto leading-relaxed"></pre>
            </div>
          </div>

          <!-- TAB 2: RESPONSE & RUNS -->
          <div id="tab-runs" class="tab-panel hidden space-y-5">
            <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 space-y-3">
              <div class="flex items-center justify-between">
                <h3 class="text-xs font-semibold text-zinc-800">Edit &amp; Replay</h3>
                @if($permissions['can_replay'])
                  <button id="btn-submit-edit-replay" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 cursor-pointer">Kirim Replay</button>
                @else
                  <span class="text-[11px] font-mono text-rose-600">Dinonaktifkan Admin</span>
                @endif
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                <select id="edit-method" class="px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 font-mono text-xs">
                  <option>POST</option><option>PUT</option><option>PATCH</option><option>GET</option><option>DELETE</option>
                </select>
                <input id="edit-target" type="url" class="sm:col-span-3 px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 font-mono text-xs" />
              </div>
              <textarea id="edit-body" rows="6" class="w-full p-3 rounded-lg bg-white border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500"></textarea>
            </div>

            <div>
              <h3 class="text-xs font-semibold text-zinc-700 mb-2">Execution History (Runs)</h3>
              <div id="runs-list" class="space-y-3"></div>
            </div>
          </div>

          <!-- TAB 3: DIFF VIEWER -->
          <div id="tab-diff" class="tab-panel hidden space-y-4">
            <div class="flex flex-wrap items-center gap-2 bg-zinc-50 p-3 rounded-xl border border-zinc-200">
              <select id="diff-left" class="flex-1 px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 text-xs font-mono"></select>
              <span class="text-xs font-mono text-zinc-400">vs</span>
              <select id="diff-right" class="flex-1 px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 text-xs font-mono"></select>
              <button id="btn-run-diff" class="px-3.5 py-1.5 rounded-lg bg-zinc-950 text-white text-xs font-medium hover:bg-indigo-600 cursor-pointer">Bandingkan</button>
            </div>
            <div id="diff-summary" class="text-xs font-mono text-zinc-600"></div>
            <div id="diff-results" class="space-y-2"></div>
          </div>

          <!-- TAB 4: STRESS TEST -->
          <div id="tab-stress" class="tab-panel hidden space-y-4">
            <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 flex flex-wrap items-center justify-between gap-3">
              <div>
                <h3 class="text-xs font-semibold text-zinc-800">Batch / Idempotency Stress Replay</h3>
                <p class="text-[11px] text-zinc-500">Kirim request yang sama paralel via Python <code class="font-mono">asyncio.gather()</code>.</p>
              </div>
              <div class="flex items-center gap-2">
                <select id="stress-count" class="px-2.5 py-1.5 rounded-lg bg-white border border-zinc-200 text-xs font-mono">
                  <option value="5">5x Requests</option>
                  <option value="10" selected>10x Requests</option>
                  <option value="20">20x Requests</option>
                </select>
                @if($permissions['can_stress_test'])
                  <button id="btn-run-stress" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 cursor-pointer">Jalankan Stress Test</button>
                @else
                  <span class="text-[11px] font-mono text-rose-600 px-2 py-1 rounded bg-rose-50 border border-rose-200">Dinonaktifkan Admin</span>
                @endif
              </div>
            </div>
            <div id="stress-results" class="text-xs text-zinc-500">Belum ada stress test dijalankan.</div>
          </div>

          <!-- TAB 5: SCHEMA & DIAGNOSTICS + AI ERROR EXPLAINER (PRD F10) -->
          <div id="tab-schema" class="tab-panel hidden space-y-4">
            <!-- AI Error Explainer Card (at top so result is immediately visible!) -->
            <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/40 p-4 space-y-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h3 class="text-xs font-bold text-indigo-950">AI Error &amp; Stack-Trace Explainer</h3>
                  <p class="text-[11px] text-indigo-700/80">Ringkas penyebab error &amp; langkah perbaikan menggunakan provider yang dipilih di menu <strong>API Key AI</strong>.</p>
                </div>
                <button id="btn-analyze-ai" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 cursor-pointer shrink-0">
                  <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2"/></svg>
                  <span>Analyze with AI</span>
                </button>
              </div>
              <div id="ai-analysis-result" class="hidden p-3.5 rounded-lg bg-white border border-indigo-200 text-xs text-zinc-800 whitespace-pre-wrap leading-relaxed"></div>
            </div>

            <div id="diagnostic-box"></div>
            <div id="drift-box"></div>

            <div>
              <h3 class="text-xs font-semibold text-zinc-700 mb-2">Project Baseline Schema</h3>
              <pre id="baseline-schema-view" class="p-4 rounded-xl bg-zinc-50 border border-zinc-200 font-mono text-xs text-zinc-700 overflow-x-auto"></pre>
            </div>
          </div>

        </div>
      </section>
      </div>
    </div>

    <!-- CONTENT VIEW 2: PROJECTS & ENDPOINTS -->
    <div id="view-projects" class="app-view hidden flex-1 p-6 overflow-y-auto space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-zinc-950">Projects &amp; Endpoints</h1>
          <p class="text-xs text-zinc-500">Kelola URL Ingest Python FastAPI, Target Forward lokal, atau hapus project yang tidak terpakai.</p>
        </div>
        @if($permissions['can_create_project'])
          <button onclick="document.getElementById('btn-open-new-project').click()" class="px-4 py-2 rounded-xl bg-zinc-950 text-white text-xs font-semibold hover:bg-indigo-600 cursor-pointer">
            + Project Baru
          </button>
        @endif
      </div>

      <div class="bg-white rounded-2xl border border-zinc-200/90 p-6 max-w-2xl space-y-4">
        <h2 class="text-sm font-bold text-zinc-900">Konfigurasi Project Aktif</h2>
        <div>
          <label class="block text-xs font-medium text-zinc-600 mb-1">Ingest URL (Arahkan Webhook Luar / Postman ke Sini)</label>
          <div class="flex gap-2">
            <input id="cfg-ingest-url" type="text" readonly class="flex-1 px-3 py-2 rounded-lg bg-zinc-50 border border-zinc-200 font-mono text-xs text-zinc-800" />
            <button id="btn-copy-ingest" class="px-3.5 py-2 rounded-lg border border-zinc-200 text-xs font-semibold hover:bg-zinc-50 cursor-pointer">Copy</button>
          </div>
        </div>
        <div>
          <label class="block text-xs font-medium text-zinc-600 mb-1">Target Forward URL (Endpoint Aplikasi Lokalmu)</label>
          <input id="cfg-target-url" type="url" class="w-full px-3 py-2 rounded-lg bg-white border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500" />
        </div>
        <div class="flex items-center gap-3">
          <select id="cfg-mode" class="px-3 py-2 rounded-lg bg-white border border-zinc-200 text-xs outline-none">
            <option value="proxy_forward">Proxy &amp; Forward</option>
            <option value="capture_only">Capture Only</option>
          </select>
          <button id="btn-save-project" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 cursor-pointer">Simpan Perubahan</button>
        </div>
      </div>

      <!-- Daftar Semua Project + Delete Satu per Satu -->
      <div class="bg-white rounded-2xl border border-zinc-200/90 overflow-hidden max-w-4xl">
        <div class="px-5 py-4 border-b border-zinc-200/80 flex items-center justify-between">
          <h2 class="text-sm font-bold text-zinc-900">Semua Project</h2>
          <span class="text-xs font-mono text-zinc-400">{{ $projects->count() }} project</span>
        </div>
        <div class="divide-y divide-zinc-200/70">
          @foreach($projects as $p)
            <div class="px-5 py-3.5 flex items-center justify-between gap-4">
              <div class="min-w-0">
                <div class="text-sm font-semibold text-zinc-900 truncate">{{ $p->name }}</div>
                <div class="text-xs font-mono text-zinc-500 truncate">/ingest/{{ $p->slug }} · {{ $p->mode }}</div>
              </div>
              <button onclick="deleteProject({{ $p->id }}, '{{ addslashes($p->name) }}')" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-medium hover:bg-rose-50 cursor-pointer shrink-0">
                Hapus
              </button>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- CONTENT VIEW 3: TEST SIMULATOR & LIVE SHOOTER -->
    <div id="view-tester" class="app-view hidden flex-1 p-6 overflow-y-auto space-y-6">
      <div>
        <h1 class="text-xl font-bold text-zinc-950">Test Simulator &amp; Live Ingestion</h1>
        <p class="text-xs text-zinc-500">Kirim event simulasi 1-klik atau tembak langsung endpoint Python FastAPI dari browser.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <button data-preset="midtrans" class="test-send-btn text-left p-5 rounded-2xl bg-white border border-zinc-200 hover:border-indigo-400 shadow-2xs transition-all cursor-pointer">
          <span class="inline-block text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 mb-2">200 OK</span>
          <div class="font-bold text-sm text-zinc-900 mb-1">Midtrans Settlement</div>
          <p class="text-xs text-zinc-500">Simulasi pembayaran QRIS sukses dan membuat Baseline Schema.</p>
        </button>

        <button data-preset="github" class="test-send-btn text-left p-5 rounded-2xl bg-white border border-zinc-200 hover:border-indigo-400 shadow-2xs transition-all cursor-pointer">
          <span class="inline-block text-[10px] font-mono px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 mb-2">WEBHOOK</span>
          <div class="font-bold text-sm text-zinc-900 mb-1">GitHub Push Event</div>
          <p class="text-xs text-zinc-500">Simulasi webhook push repository dengan signature header.</p>
        </button>

        <button data-preset="drift" class="test-send-btn text-left p-5 rounded-2xl bg-white border border-amber-300 bg-amber-50/30 hover:bg-amber-50 shadow-2xs transition-all cursor-pointer">
          <span class="inline-block text-[10px] font-mono px-2 py-0.5 rounded bg-rose-50 text-rose-700 mb-2">500 + DRIFT</span>
          <div class="font-bold text-sm text-amber-950 mb-1">Schema Drift + Bug 500</div>
          <p class="text-xs text-amber-800">Simulasi tipe data berubah agar memicu error 500 &amp; peringatan Drift.</p>
        </button>
      </div>

      <!-- LIVE HTTP WEBHOOK SHOOTER -->
      <div class="bg-white rounded-2xl border border-zinc-200/90 p-6 space-y-4 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-sm font-bold text-zinc-950">Live Webhook Shooter (Real Python FastAPI Test)</h2>
            <p class="text-xs text-zinc-500">Edit JSON di bawah dan klik Tembak untuk mengirim HTTP request sungguhan ke Python FastAPI (<code class="font-mono">port 8001</code>).</p>
          </div>
          @if($permissions['can_use_live_shooter'])
            <button id="btn-live-fire" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition-colors cursor-pointer">
              Tembak Live Sekarang →
            </button>
          @else
            <span class="text-xs font-mono text-rose-600 px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200">Dinonaktifkan Admin</span>
          @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
          <select id="live-fire-method" class="px-3 py-2 rounded-lg bg-zinc-50 border border-zinc-200 font-mono text-xs font-semibold">
            <option value="POST">POST</option>
            <option value="PUT">PUT</option>
            <option value="PATCH">PATCH</option>
            <option value="GET">GET</option>
          </select>
          <input id="live-fire-url" type="text" readonly class="sm:col-span-4 px-3 py-2 rounded-lg bg-zinc-50 border border-zinc-200 font-mono text-xs text-zinc-700" />
        </div>

        <textarea id="live-fire-body" rows="6" class="w-full p-3.5 rounded-xl bg-zinc-950 text-zinc-100 font-mono text-xs outline-none leading-relaxed">{
  "order_id": "LIVE-TEST-001",
  "transaction_status": "settlement",
  "gross_amount": 250000,
  "payment_type": "qris"
}</textarea>

        <div id="live-fire-result" class="hidden rounded-xl border p-4 text-xs font-mono space-y-2"></div>
      </div>

      <div class="bg-zinc-950 text-zinc-100 rounded-2xl p-6 space-y-3">
        <div class="flex items-center justify-between">
          <span class="text-xs font-mono text-emerald-400">Uji Nyata via PowerShell → Python FastAPI (:8001)</span>
          <button id="btn-copy-ps" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-mono cursor-pointer">Copy Command</button>
        </div>
        <pre id="ps-test-cmd" class="font-mono text-xs text-zinc-300 overflow-x-auto leading-relaxed"></pre>
      </div>
    </div>

    <!-- CONTENT VIEW 4: API KEY AI MANAGER -->
    <div id="view-apikeys" class="app-view hidden flex-1 p-6 overflow-y-auto space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-xl font-bold text-zinc-950">API Key AI Manager</h1>
          <p class="text-xs text-zinc-500">Simpan API key berbagai provider AI langsung di database terenkripsi—tidak perlu bolak-balik edit <code class="font-mono">.env</code>.</p>
        </div>
        <button id="btn-save-ai-settings" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition-colors cursor-pointer">
          Simpan Pengaturan AI
        </button>
      </div>

      <div id="ai-save-toast" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800">
        ✓ Pengaturan API Key AI berhasil disimpan ke MySQL!
      </div>

      <!-- Active Provider Selector -->
      <div class="bg-white rounded-2xl border border-zinc-200/90 p-5 max-w-4xl space-y-3">
        <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500">Provider AI Aktif untuk "Analyze with AI"</label>
        <select id="ai-active-provider" class="w-full sm:w-80 px-3.5 py-2.5 rounded-xl bg-zinc-50 border border-zinc-200 text-sm font-semibold text-zinc-900 outline-none focus:border-indigo-500">
          <option value="local" {{ $aiConfig['active_provider'] === 'local' ? 'selected' : '' }}>Offline Local Heuristic (Tanpa API Key)</option>
          <option value="gemini" {{ $aiConfig['active_provider'] === 'gemini' ? 'selected' : '' }}>Google Gemini (gemini-3.5-flash-lite)</option>
          <option value="deepseek" {{ $aiConfig['active_provider'] === 'deepseek' ? 'selected' : '' }}>DeepSeek (deepseek-chat)</option>
          <option value="openrouter" {{ $aiConfig['active_provider'] === 'openrouter' ? 'selected' : '' }}>OpenRouter</option>
          <option value="9router" {{ $aiConfig['active_provider'] === '9router' ? 'selected' : '' }}>9Router</option>
          <option value="claude" {{ $aiConfig['active_provider'] === 'claude' ? 'selected' : '' }}>Claude.ai / Anthropic</option>
          <option value="openai" {{ $aiConfig['active_provider'] === 'openai' ? 'selected' : '' }}>OpenAI (gpt-4o-mini)</option>
          <option value="custom" {{ $aiConfig['active_provider'] === 'custom' ? 'selected' : '' }}>Custom OpenAI-Compatible Endpoint</option>
        </select>
      </div>

      <!-- Provider Keys Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl">
        @php
          $aiProviders = [
            ['key' => 'gemini', 'name' => 'Google Gemini', 'ph' => 'AIzaSy...'],
            ['key' => 'deepseek', 'name' => 'DeepSeek', 'ph' => 'sk-...'],
            ['key' => 'openrouter', 'name' => 'OpenRouter', 'ph' => 'sk-or-v1-...'],
            ['key' => '9router', 'name' => '9Router', 'ph' => 'sk-...'],
            ['key' => 'claude', 'name' => 'Claude.ai (Anthropic)', 'ph' => 'sk-ant-...'],
            ['key' => 'openai', 'name' => 'OpenAI', 'ph' => 'sk-proj-...'],
          ];
        @endphp

        @foreach ($aiProviders as $ap)
          @php $masked = $aiConfig['masked_keys'][$ap['key']] ?? null; @endphp
          <div class="bg-white rounded-2xl border border-zinc-200/90 p-5 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
              <span class="text-sm font-bold text-zinc-900">{{ $ap['name'] }}</span>
              <div class="flex items-center gap-1.5">
                <span id="badge-key-{{ $ap['key'] }}" class="text-[11px] font-mono px-2 py-0.5 rounded {{ $masked ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-zinc-100 text-zinc-500' }}">
                  {{ $masked ? '✓ Tersimpan' : 'Belum diisi' }}
                </span>
                <button id="btn-del-key-{{ $ap['key'] }}" onclick="deleteAiKey('{{ $ap['key'] }}')" class="{{ $masked ? '' : 'hidden' }} text-[11px] font-mono px-2 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 cursor-pointer">
                  Hapus
                </button>
              </div>
            </div>
            <div id="masked-preview-{{ $ap['key'] }}" class="{{ $masked ? '' : 'hidden' }} px-3 py-1.5 rounded-lg bg-zinc-100 border border-zinc-200 font-mono text-xs text-zinc-700">
              {{ $masked }}
            </div>
            <input
              type="password"
              data-provider-key="{{ $ap['key'] }}"
              placeholder="{{ $masked ? 'Isi untuk mengganti API key...' : $ap['ph'] }}"
              class="ai-key-field w-full px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500 focus:bg-white"
            />
          </div>
        @endforeach
      </div>

      <!-- Custom OpenAI-Compatible Provider -->
      @php $maskedCustom = $aiConfig['masked_keys']['custom'] ?? null; @endphp
      <div class="bg-white rounded-2xl border border-zinc-200/90 p-5 max-w-4xl space-y-3">
        <div class="flex items-center justify-between gap-2">
          <span class="text-sm font-bold text-zinc-900">Custom OpenAI-Compatible Provider (Groq, Together, Ollama, dll)</span>
          <div class="flex items-center gap-1.5">
            <span id="badge-key-custom" class="text-[11px] font-mono px-2 py-0.5 rounded {{ $maskedCustom ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-zinc-100 text-zinc-500' }}">
              {{ $maskedCustom ? '✓ Tersimpan' : 'Opsional' }}
            </span>
            <button id="btn-del-key-custom" onclick="deleteAiKey('custom')" class="{{ $maskedCustom ? '' : 'hidden' }} text-[11px] font-mono px-2 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 cursor-pointer">
              Hapus
            </button>
          </div>
        </div>
        <div id="masked-preview-custom" class="{{ $maskedCustom ? '' : 'hidden' }} px-3 py-1.5 rounded-lg bg-zinc-100 border border-zinc-200 font-mono text-xs text-zinc-700">
          {{ $maskedCustom }}
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <input id="ai-custom-base" type="url" value="{{ $aiConfig['custom_base_url'] }}" placeholder="https://api.groq.com/openai/v1" class="px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500" />
          <input id="ai-custom-model" type="text" value="{{ $aiConfig['custom_model'] }}" placeholder="llama-3.3-70b-versatile" class="px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500" />
          <input type="password" data-provider-key="custom" placeholder="API Key..." class="ai-key-field px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500" />
        </div>
      </div>
    </div>

  </div>

  <!-- New Project Modal -->
  <div id="modal-new-project" class="fixed inset-0 z-50 bg-zinc-950/40 hidden items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-zinc-200 shadow-xl p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h2 class="text-base font-bold text-zinc-900">Buat Project Webhook Baru</h2>
        <button id="btn-close-modal" class="text-zinc-400 hover:text-zinc-700 text-lg cursor-pointer">×</button>
      </div>
      <form id="form-new-project" class="space-y-3">
        <div>
          <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Project</label>
          <input id="new-proj-name" type="text" required placeholder="Misal: Toko Online Webhook" class="w-full px-3 py-2 rounded-lg border border-zinc-200 text-sm outline-none focus:border-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-medium text-zinc-700 mb-1">Target Local URL</label>
          <input id="new-proj-target" type="url" placeholder="http://127.0.0.1:8000/api/mock-webhook-receiver" class="w-full px-3 py-2 rounded-lg border border-zinc-200 font-mono text-xs outline-none focus:border-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-medium text-zinc-700 mb-1">Mode Operasi</label>
          <select id="new-proj-mode" class="w-full px-3 py-2 rounded-lg border border-zinc-200 text-sm outline-none">
            <option value="proxy_forward">Proxy &amp; Forward</option>
            <option value="capture_only">Capture Only</option>
          </select>
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-zinc-950 text-white text-sm font-medium hover:bg-indigo-600 cursor-pointer">Simpan Project</button>
      </form>
    </div>
  </div>

  <!-- Fixed Mobile Bottom Navigation Bar (< 768px) -->
  <nav class="mobile-bottom-nav md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-zinc-200/90 px-1 pt-1.5 pb-safe flex items-center justify-around">
    <button type="button" data-nav="inspector" class="mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-semibold text-indigo-600 cursor-pointer min-w-[56px]">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      <span>Inspector</span>
    </button>
    <button type="button" data-nav="projects" class="mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[56px]">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
      <span>Projects</span>
    </button>
    <button type="button" data-nav="tester" class="mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[56px]">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
      <span>Simulator</span>
    </button>
    <button type="button" data-nav="apikeys" class="mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[56px]">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
      <span>API AI</span>
    </button>
    @if(auth()->user()->isAdmin())
      <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 min-w-[56px]">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Admin</span>
      </a>
    @endif
  </nav>

  <script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const engineBaseUrl = @json($engineUrl);
    const userPerms = @json($permissions);
    let projects = @json($projects);
    let activeProject = projects[0] || null;
    let activeEvent = null;
    let lastLoadedEvents = [];
    let revealSecrets = false;
    let baselineSchema = null;

    const sensitiveKeys = ['authorization', 'x-api-key', 'x-signature', 'x-signature-key', 'x-hub-signature-256', 'cookie'];

    async function api(url, method = 'GET', body = null) {
      const opts = {
        method,
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      };
      if (body !== null) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
      }
      const res = await fetch(url, opts);
      return res.json();
    }

    function esc(val) {
      return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    // Smooth Hamburger Sidebar Toggle (Icon-Only Centered Mode on Desktop!)
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const brandHeader = document.getElementById('brand-header');
    const userCard = document.getElementById('user-card');
    let desktopOpen = true;

    function applySidebarMode() {
      const texts = sidebar.querySelectorAll('.nav-text');
      const items = sidebar.querySelectorAll('.nav-item');

      if (desktopOpen) {
        sidebar.classList.remove('md:w-[72px]');
        sidebar.classList.add('md:w-64');
        brandHeader.classList.remove('justify-center', 'px-0');
        brandHeader.classList.add('justify-between', 'px-5');
        userCard.classList.remove('justify-center', 'p-2');
        userCard.classList.add('justify-between', 'p-3');
        texts.forEach((el) => el.classList.remove('hidden'));
        items.forEach((el) => {
          el.classList.remove('justify-center', 'px-0');
          el.classList.add('px-3');
        });
      } else {
        sidebar.classList.remove('md:w-64');
        sidebar.classList.add('md:w-[72px]');
        brandHeader.classList.remove('justify-between', 'px-5');
        brandHeader.classList.add('justify-center', 'px-0');
        userCard.classList.remove('justify-between', 'p-3');
        userCard.classList.add('justify-center', 'p-2');
        texts.forEach((el) => el.classList.add('hidden'));
        items.forEach((el) => {
          el.classList.remove('px-3');
          el.classList.add('justify-center', 'px-0');
        });
      }
    }

    document.getElementById('btn-toggle-sidebar').addEventListener('click', () => {
      if (window.innerWidth < 768) {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full', !isClosed);
        backdrop.classList.toggle('hidden', !isClosed);
      } else {
        desktopOpen = !desktopOpen;
        applySidebarMode();
      }
    });

    backdrop.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    });

    // Navigation Switcher (Preserves Icon-Only Centered Mode & Hover Contrast!)
    window.switchNav = function(name) {
      document.querySelectorAll('.app-view').forEach((v) => v.classList.add('hidden'));
      document.getElementById(`view-${name}`).classList.remove('hidden');

      document.querySelectorAll('.app-nav-btn').forEach((btn) => {
        const centerClasses = desktopOpen ? 'px-3' : 'justify-center px-0';
        if (btn.dataset.nav === name) {
          btn.className = `app-nav-btn nav-item flex items-center gap-2.5 ${centerClasses} py-2.5 rounded-xl text-xs font-semibold bg-zinc-950 text-white transition-all cursor-pointer`;
        } else {
          btn.className = `app-nav-btn nav-item flex items-center gap-2.5 ${centerClasses} py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer`;
        }
      });

      document.querySelectorAll('.mobile-nav-btn').forEach((btn) => {
        if (btn.dataset.nav === name) {
          btn.classList.add('text-indigo-600', 'font-semibold');
          btn.classList.remove('text-zinc-500', 'font-medium');
        } else {
          btn.classList.remove('text-indigo-600', 'font-semibold');
          btn.classList.add('text-zinc-500', 'font-medium');
        }
      });

      if (window.innerWidth < 768) {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    };
    document.querySelectorAll('.app-nav-btn, .mobile-nav-btn').forEach((btn) => {
      btn.addEventListener('click', () => switchNav(btn.dataset.nav));
    });

    // Engine Health
    async function checkEngine() {
      const dot = document.getElementById('engine-dot');
      const txt = document.getElementById('engine-text');
      try {
        const res = await api('/dashboard/api/engine-health');
        if (res.online) {
          dot.className = 'w-2 h-2 rounded-full bg-emerald-500';
          txt.textContent = 'Python Engine Online';
        } else {
          dot.className = 'w-2 h-2 rounded-full bg-amber-400';
          txt.textContent = 'Engine Offline (Laravel Mode)';
        }
      } catch {
        dot.className = 'w-2 h-2 rounded-full bg-rose-500';
        txt.textContent = 'Engine Offline';
      }
    }
    checkEngine();
    setInterval(checkEngine, 8000);

    function syncProjectConfig() {
      if (!activeProject) return;
      const ingestUrl = `${engineBaseUrl}/ingest/${activeProject.slug}`;
      document.getElementById('top-ingest-label').textContent = `/ingest/${activeProject.slug}`;
      const mobileLbl = document.getElementById('mobile-ingest-label');
      if (mobileLbl) mobileLbl.textContent = `/ingest/${activeProject.slug}`;
      document.getElementById('cfg-ingest-url').value = ingestUrl;
      document.getElementById('cfg-target-url').value = activeProject.target_url || '';
      document.getElementById('cfg-mode').value = activeProject.mode;
      document.getElementById('live-fire-url').value = ingestUrl;
      document.getElementById('ps-test-cmd').textContent = `Invoke-RestMethod -Uri "${ingestUrl}" -Method Post -ContentType "application/json" -Body '{"order_id":"REAL-001","gross_amount":250000,"status":"paid"}'`;
    }

    document.getElementById('project-selector').addEventListener('change', (e) => {
      activeProject = projects.find((p) => p.id === Number(e.target.value));
      activeEvent = null;
      document.getElementById('inspector-empty').classList.remove('hidden');
      document.getElementById('inspector-content').classList.add('hidden');
      document.getElementById('btn-quick-replay').disabled = true;
      document.getElementById('btn-delete-active-event')?.classList.add('hidden');
      syncProjectConfig();
      loadEvents();
    });

    document.getElementById('btn-copy-ingest-top').addEventListener('click', () => {
      if (activeProject) navigator.clipboard.writeText(`${engineBaseUrl}/ingest/${activeProject.slug}`);
    });
    document.getElementById('btn-copy-ingest').addEventListener('click', () => {
      navigator.clipboard.writeText(document.getElementById('cfg-ingest-url').value);
    });
    document.getElementById('btn-copy-ps').addEventListener('click', () => {
      navigator.clipboard.writeText(document.getElementById('ps-test-cmd').textContent);
    });

    document.getElementById('btn-save-project').addEventListener('click', async () => {
      if (!activeProject) return;
      const res = await api(`/dashboard/api/projects/${activeProject.id}`, 'PATCH', {
        target_url: document.getElementById('cfg-target-url').value || null,
        mode: document.getElementById('cfg-mode').value,
      });
      if (res.project) {
        activeProject = res.project;
        projects = projects.map((p) => (p.id === activeProject.id ? activeProject : p));
        syncProjectConfig();
        alert('Konfigurasi project disimpan!');
      }
    });

    window.deleteProject = async function(id, name) {
      if (!confirm(`Hapus project "${name}" beserta semua event-nya?`)) return;
      const res = await api(`/dashboard/api/projects/${id}`, 'DELETE');
      if (res.deleted) location.reload();
    };

    // New Project Modal
    const modal = document.getElementById('modal-new-project');
    document.getElementById('btn-open-new-project')?.addEventListener('click', () => {
      modal.classList.remove('hidden'); modal.classList.add('flex');
    });
    document.getElementById('btn-close-modal').addEventListener('click', () => {
      modal.classList.add('hidden'); modal.classList.remove('flex');
    });
    document.getElementById('form-new-project').addEventListener('submit', async (e) => {
      e.preventDefault();
      const res = await api('/dashboard/api/projects', 'POST', {
        name: document.getElementById('new-proj-name').value,
        target_url: document.getElementById('new-proj-target').value || null,
        mode: document.getElementById('new-proj-mode').value,
      });
      if (res.project) location.reload();
    });

    // Events Stream + Delete 1-by-1 & Delete All
    function statusBadgeClass(code) {
      if (!code) return 'bg-rose-50 text-rose-700 border-rose-200';
      if (code >= 200 && code < 300) return 'bg-emerald-50 text-emerald-700 border-emerald-200';
      if (code >= 400 && code < 500) return 'bg-amber-50 text-amber-700 border-amber-200';
      return 'bg-rose-50 text-rose-700 border-rose-200';
    }

    window.deleteEvent = async function(id, e) {
      if (e) e.stopPropagation();
      if (!userPerms.can_delete_events) return alert('Admin menonaktifkan izin hapus event.');
      const res = await api(`/dashboard/api/events/${id}`, 'DELETE');
      if (res.deleted) {
        if (activeEvent && activeEvent.id === id) {
          activeEvent = null;
          document.getElementById('inspector-empty').classList.remove('hidden');
          document.getElementById('inspector-content').classList.add('hidden');
          document.getElementById('btn-quick-replay').disabled = true;
          document.getElementById('btn-delete-active-event')?.classList.add('hidden');
        }
        await loadEvents();
      }
    };

    document.getElementById('btn-delete-all-events')?.addEventListener('click', async () => {
      if (!activeProject) return;
      if (!confirm(`Hapus SEMUA event di project "${activeProject.name}"?`)) return;
      const res = await api(`/dashboard/api/projects/${activeProject.id}/events`, 'DELETE');
      if (res.deleted_all) {
        activeEvent = null;
        document.getElementById('inspector-empty').classList.remove('hidden');
        document.getElementById('inspector-content').classList.add('hidden');
        document.getElementById('btn-quick-replay').disabled = true;
        document.getElementById('btn-delete-active-event')?.classList.add('hidden');
        await loadEvents();
      }
    });

    document.getElementById('btn-delete-active-event')?.addEventListener('click', () => {
      if (activeEvent) deleteEvent(activeEvent.id);
    });

    async function loadEvents() {
      if (!activeProject) return;
      const params = new URLSearchParams({
        search: document.getElementById('filter-search').value,
        status_group: document.getElementById('filter-status').value,
        drift_only: document.getElementById('filter-drift').checked ? '1' : '0',
      });
      const res = await api(`/dashboard/api/projects/${activeProject.id}/events?${params}`);
      lastLoadedEvents = res.events || [];
      baselineSchema = res.baseline_schema;
      if (res.metrics) {
        document.getElementById('metric-total').textContent = res.metrics.total_events;
        document.getElementById('metric-success').textContent = `${res.metrics.success_rate}%`;
        document.getElementById('metric-latency').textContent = `${res.metrics.avg_latency_ms} ms`;
        document.getElementById('metric-issues').textContent = `${res.metrics.error_5xx_count} / ${res.metrics.drift_count}`;
      }
      const list = document.getElementById('event-stream-list');

      if (!res.events || res.events.length === 0) {
        list.innerHTML = '<div class="text-center py-10 text-xs text-zinc-400">Belum ada event. Buka Test Simulator untuk mengirim event uji coba!</div>';
        return;
      }

      list.innerHTML = res.events.map((ev) => {
        const latest = ev.runs && ev.runs[0];
        const code = latest?.response_status ?? 'ERR';
        const latency = latest?.latency_ms ? `${Math.round(latest.latency_ms)}ms` : '-';
        const isSel = activeEvent && activeEvent.id === ev.id;
        const delBtn = userPerms.can_delete_events
          ? `<button onclick="deleteEvent(${ev.id}, event)" title="Hapus event" class="p-1 rounded text-zinc-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">×</button>`
          : '';
        return `
          <div onclick="selectEvent(${ev.id})" class="w-full text-left p-3 rounded-xl border transition-all cursor-pointer ${isSel ? 'bg-indigo-50/60 border-indigo-400 shadow-2xs' : 'bg-zinc-50/70 border-zinc-200/80 hover:bg-white hover:border-zinc-300'}">
            <div class="flex items-center justify-between gap-2 mb-1">
              <div class="flex items-center gap-1.5 min-w-0">
                <span class="px-1.5 py-0.5 rounded bg-white border border-zinc-200 text-zinc-700 font-mono text-[10px] font-semibold">${esc(ev.method)}</span>
                <span class="font-mono text-xs font-medium text-zinc-900 truncate">${esc(ev.path)}</span>
              </div>
              <div class="flex items-center gap-1 shrink-0">
                <span class="px-1.5 py-0.5 rounded border font-mono text-[10px] font-semibold ${statusBadgeClass(latest?.response_status)}">${esc(code)}</span>
                ${delBtn}
              </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-mono text-zinc-400">
              <span>${esc(latency)}</span>
              ${ev.has_schema_drift ? '<span class="text-amber-600 font-semibold">⚠ DRIFT</span>' : '<span>OK</span>'}
            </div>
          </div>
        `;
      }).join('');
    }

    document.getElementById('btn-refresh-events').addEventListener('click', loadEvents);
    document.getElementById('filter-search').addEventListener('input', loadEvents);
    document.getElementById('filter-status').addEventListener('change', loadEvents);
    document.getElementById('filter-drift').addEventListener('change', loadEvents);

    document.querySelectorAll('.test-send-btn').forEach((btn) => {
      btn.addEventListener('click', async () => {
        if (!activeProject) return;
        const res = await api(`/dashboard/api/projects/${activeProject.id}/test-event`, 'POST', {
          preset: btn.dataset.preset,
        });
        switchNav('inspector');
        await loadEvents();
        if (res.event) selectEvent(res.event.id);
      });
    });

    // Live Webhook Shooter
    document.getElementById('btn-live-fire')?.addEventListener('click', async () => {
      if (!activeProject) return;
      const box = document.getElementById('live-fire-result');
      const ingestUrl = `${engineBaseUrl}/ingest/${activeProject.slug}`;
      const method = document.getElementById('live-fire-method').value;
      const bodyRaw = document.getElementById('live-fire-body').value;

      box.classList.remove('hidden');
      box.className = 'rounded-xl border border-indigo-200 bg-indigo-50 p-4 text-xs font-mono text-indigo-800';
      box.textContent = `Mengirim ${method} langsung ke ${ingestUrl}...`;

      const t0 = performance.now();
      try {
        const opts = { method, headers: { 'Content-Type': 'application/json' } };
        if (method !== 'GET') opts.body = bodyRaw;

        const resp = await fetch(ingestUrl, opts);
        const text = await resp.text();
        const ms = (performance.now() - t0).toFixed(1);

        const isOk = resp.status >= 200 && resp.status < 300;
        box.className = `rounded-xl border p-4 text-xs font-mono space-y-2 ${isOk ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-amber-200 bg-amber-50 text-amber-900'}`;
        box.innerHTML = `
          <div class="flex items-center justify-between gap-2 flex-wrap">
            <span><strong>${isOk ? 'BERHASIL' : 'TERTANGKAP'}</strong> via python-fastapi · HTTP ${resp.status} · ${ms} ms</span>
            <button onclick="switchNav('inspector'); loadEvents();" class="px-3 py-1 rounded-lg bg-zinc-900 text-white text-[11px] font-semibold hover:bg-indigo-600 cursor-pointer">Lihat di Live Inspector →</button>
          </div>
          <pre class="p-3 rounded-lg bg-zinc-950 text-zinc-100 overflow-x-auto">${esc(text || '(empty)')}</pre>
        `;
        await loadEvents();
      } catch (err) {
        box.className = 'rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs font-mono text-rose-800';
        box.textContent = 'Gagal menghubungi Python Engine (:8001): ' + err.message;
      }
    });

    window.selectEvent = async function(id) {
      const res = await api(`/dashboard/api/events/${id}`);
      if (!res.event) return;
      activeEvent = res.event;

      document.getElementById('inspector-empty').classList.add('hidden');
      document.getElementById('inspector-content').classList.remove('hidden');
      document.getElementById('btn-quick-replay').disabled = !userPerms.can_replay;
      document.getElementById('btn-top-analyze-ai').disabled = false;
      document.getElementById('btn-delete-active-event')?.classList.remove('hidden');

      document.getElementById('req-method').textContent = activeEvent.method;
      document.getElementById('req-path').textContent = activeEvent.path;
      document.getElementById('req-ip').textContent = activeEvent.source_ip ? `· ${activeEvent.source_ip}` : '';
      renderHeaders();
      document.getElementById('req-body').textContent = activeEvent.body_raw || '(empty)';

      document.getElementById('edit-method').value = activeEvent.method;
      document.getElementById('edit-target').value = activeProject?.target_url || '';
      document.getElementById('edit-body').value = activeEvent.body_raw || '';
      renderRuns();
      renderDiffSelectors();
      renderSchemaAndDiagnostics();
      loadEvents();

      // Master-detail mobile switch: show detail pane on <1024px
      if (window.innerWidth < 1024) {
        document.getElementById('pane-stream')?.classList.add('hidden');
        const detail = document.getElementById('pane-detail');
        if (detail) {
          detail.classList.remove('hidden');
          detail.classList.add('flex');
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    };

    document.getElementById('btn-mobile-back-stream')?.addEventListener('click', () => {
      document.getElementById('pane-detail')?.classList.add('hidden');
      document.getElementById('pane-detail')?.classList.remove('flex');
      document.getElementById('pane-stream')?.classList.remove('hidden');
    });

    document.getElementById('btn-copy-ingest-mobile')?.addEventListener('click', () => {
      if (!activeProject) return;
      navigator.clipboard.writeText(`${engineBaseUrl}/ingest/${activeProject.slug}`);
      const lbl = document.getElementById('mobile-ingest-label');
      const prev = lbl.textContent;
      lbl.textContent = '✓ Tersalin ke clipboard!';
      setTimeout(() => { lbl.textContent = prev; }, 1400);
    });

    function renderHeaders() {
      const hdrs = activeEvent?.headers_json || {};
      document.getElementById('req-headers').innerHTML = Object.entries(hdrs).map(([k, v]) => {
        const isSens = sensitiveKeys.includes(k.toLowerCase());
        const displayVal = (isSens && !revealSecrets) ? String(v).slice(0, 6) + '••••••••' : v;
        return `<div class="px-3 py-2 flex items-start justify-between gap-4">
          <span class="text-zinc-500 shrink-0">${esc(k)}</span>
          <span class="text-zinc-900 break-all text-right">${esc(displayVal)}</span>
        </div>`;
      }).join('');
    }

    document.getElementById('btn-toggle-mask').addEventListener('click', (e) => {
      revealSecrets = !revealSecrets;
      e.target.textContent = revealSecrets ? 'Hide Secrets' : 'Reveal Secrets';
      renderHeaders();
    });

    document.getElementById('btn-copy-json').addEventListener('click', () => {
      if (activeEvent) navigator.clipboard.writeText(activeEvent.body_raw || '');
    });

    document.getElementById('btn-copy-curl').addEventListener('click', () => {
      if (!activeEvent) return;
      const target = activeProject?.target_url || 'http://127.0.0.1:8000/api/webhook';
      const hdrFlags = Object.entries(activeEvent.headers_json || {})
        .map(([k, v]) => `-H "${k}: ${v}"`).join(' \\\n  ');
      const curl = `curl -X ${activeEvent.method} "${target}" \\\n  ${hdrFlags} \\\n  -d '${(activeEvent.body_raw || '').replace(/'/g, "'\\''")}'`;
      navigator.clipboard.writeText(curl);
      alert('Perintah cURL berhasil disalin!');
    });

    document.getElementById('btn-export-phpunit').addEventListener('click', () => {
      if (!activeEvent) return;
      const payload = activeEvent.body_raw || '{}';
      const phpCode = `public function test_webhook_replay(): void\n{\n    $payload = json_decode('${payload.replace(/'/g, "\\'")}', true);\n\n    $response = $this->${activeEvent.method.toLowerCase()}Json('${activeEvent.path}', $payload);\n\n    $response->assertStatus(200);\n}`;
      navigator.clipboard.writeText(phpCode);
      alert('Test case Laravel PHPUnit berhasil disalin!');
    });

    document.getElementById('btn-export-pytest').addEventListener('click', () => {
      if (!activeEvent) return;
      const target = activeProject?.target_url || 'http://127.0.0.1:8000/api/webhook';
      const pyCode = `import httpx\n\ndef test_webhook_replay():\n    payload = ${activeEvent.body_raw || '{}'}\n    res = httpx.request("${activeEvent.method}", "${target}", json=payload)\n    assert res.status_code == 200`;
      navigator.clipboard.writeText(pyCode);
      alert('Test case Python Pytest berhasil disalin!');
    });

    document.getElementById('btn-replay-failed')?.addEventListener('click', async () => {
      if (!activeProject) return;
      const res = await api(`/dashboard/api/projects/${activeProject.id}/replay-failed`, 'POST', {});
      alert(`Berhasil me-replay ${res.replayed_count ?? 0} event gagal (5xx/ERR)!`);
      await loadEvents();
      if (activeEvent) await selectEvent(activeEvent.id);
    });

    function renderRuns() {
      const runs = activeEvent?.runs || [];
      document.getElementById('runs-list').innerHTML = runs.map((r, idx) => `
        <div class="rounded-xl border border-zinc-200 p-4 space-y-2">
          <div class="flex items-center justify-between text-xs font-mono">
            <div class="flex items-center gap-2">
              <span class="font-semibold text-zinc-900">${r.is_original ? 'Original Run' : `Replay Run #${runs.length - idx}`}</span>
              <span class="px-2 py-0.5 rounded border ${statusBadgeClass(r.response_status)}">${esc(r.response_status ?? 'ERR')}</span>
            </div>
            <span class="text-zinc-500">${r.latency_ms ? `${esc(r.latency_ms)} ms` : '-'}</span>
          </div>
          ${r.diagnostic_hint ? `<div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">${esc(r.diagnostic_hint)}</div>` : ''}
          <pre class="p-3 rounded-lg bg-zinc-950 text-zinc-100 font-mono text-[11px] overflow-x-auto">${esc(r.response_body_raw || r.error_message || '(no body)')}</pre>
        </div>
      `).join('');
    }

    document.getElementById('btn-quick-replay').addEventListener('click', async () => {
      if (!activeEvent) return;
      await api(`/dashboard/api/events/${activeEvent.id}/replay`, 'POST', {});
      await selectEvent(activeEvent.id);
    });

    document.getElementById('btn-submit-edit-replay')?.addEventListener('click', async () => {
      if (!activeEvent) return;
      await api(`/dashboard/api/events/${activeEvent.id}/replay`, 'POST', {
        method: document.getElementById('edit-method').value,
        target_url: document.getElementById('edit-target').value,
        body_raw: document.getElementById('edit-body').value,
      });
      await selectEvent(activeEvent.id);
    });

    function renderDiffSelectors() {
      const runs = activeEvent?.runs || [];
      const left = document.getElementById('diff-left');
      const right = document.getElementById('diff-right');
      const opts = runs.map((r, idx) => `<option value="${r.id}">${r.is_original ? 'Original' : `Run #${runs.length - idx}`} (${r.response_status ?? 'ERR'} · ${r.latency_ms ?? 0}ms)</option>`).join('');
      left.innerHTML = opts;
      right.innerHTML = opts;
      if (runs.length >= 2) { left.selectedIndex = 1; right.selectedIndex = 0; }
    }

    document.getElementById('btn-run-diff').addEventListener('click', async () => {
      const leftId = document.getElementById('diff-left').value;
      const rightId = document.getElementById('diff-right').value;
      if (!leftId || !rightId) return;
      const res = await api('/dashboard/api/diff', 'POST', { left_run_id: leftId, right_run_id: rightId });
      document.getElementById('diff-summary').textContent = `Status: ${res.left.response_status ?? 'ERR'} (${res.left.latency_ms}ms) → ${res.right.response_status ?? 'ERR'} (${res.right.latency_ms}ms)`;
      const box = document.getElementById('diff-results');
      if (!res.changes || res.changes.length === 0) {
        box.innerHTML = '<div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">Tidak ada perbedaan JSON pada response body.</div>';
        return;
      }
      const colors = {
        ADDED: 'bg-emerald-50 border-emerald-200 text-emerald-800',
        REMOVED: 'bg-rose-50 border-rose-200 text-rose-800',
        MODIFIED: 'bg-amber-50 border-amber-200 text-amber-800',
        TYPE_CHANGED: 'bg-purple-50 border-purple-200 text-purple-800',
      };
      box.innerHTML = res.changes.map((c) => `
        <div class="p-3 rounded-lg border font-mono text-xs ${colors[c.kind] || 'bg-zinc-50 border-zinc-200'}">
          <span class="font-bold">[${esc(c.kind)}]</span> ${esc(c.path)}: ${esc(JSON.stringify(c.left))} → ${esc(JSON.stringify(c.right))}
        </div>
      `).join('');
    });

    document.getElementById('btn-run-stress')?.addEventListener('click', async () => {
      if (!activeEvent) return;
      const box = document.getElementById('stress-results');
      box.innerHTML = '<div class="text-xs font-mono text-indigo-600">Menjalankan batch parallel replay...</div>';
      const res = await api(`/dashboard/api/events/${activeEvent.id}/stress-replay`, 'POST', {
        count: Number(document.getElementById('stress-count').value),
      });
      box.innerHTML = `
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-3">
          <div class="p-3 rounded-xl border border-zinc-200 bg-white"><div class="text-[10px] font-mono text-zinc-400">COUNT</div><div class="font-bold text-zinc-900">${esc(res.count)}x</div></div>
          <div class="p-3 rounded-xl border border-zinc-200 bg-white"><div class="text-[10px] font-mono text-zinc-400">AVG LATENCY</div><div class="font-bold text-zinc-900">${esc(res.avg_latency_ms)} ms</div></div>
          <div class="p-3 rounded-xl border border-zinc-200 bg-white"><div class="text-[10px] font-mono text-zinc-400">MIN / MAX</div><div class="font-bold text-zinc-900">${esc(res.min_latency_ms)} / ${esc(res.max_latency_ms)} ms</div></div>
          <div class="p-3 rounded-xl border border-zinc-200 bg-white"><div class="text-[10px] font-mono text-zinc-400">IDEMPOTENT</div><div class="font-bold ${res.is_idempotent ? 'text-emerald-600' : 'text-rose-600'}">${res.is_idempotent ? 'PASSED' : 'FAILED'}</div></div>
        </div>
        <div class="text-xs font-mono text-zinc-600">Engine: ${esc(res.engine || 'laravel')} · Status: ${esc(JSON.stringify(res.status_counts))}</div>
      `;
      await selectEvent(activeEvent.id);
    });

    function renderSchemaAndDiagnostics() {
      const latest = activeEvent?.runs?.[0];
      document.getElementById('diagnostic-box').innerHTML = latest?.diagnostic_hint
        ? `<div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900"><strong>Diagnostic Hint:</strong> ${esc(latest.diagnostic_hint)}</div>`
        : `<div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">Tidak ada error terdeteksi pada eksekusi terakhir.</div>`;

      const drifts = activeEvent?.schema_drift_details_json || [];
      document.getElementById('drift-box').innerHTML = drifts.length > 0
        ? `<div class="p-4 rounded-xl bg-rose-50 border border-rose-200 space-y-1.5"><div class="text-xs font-bold text-rose-800">Schema Drift Detected (${drifts.length})</div>${drifts.map(d => `<div class="font-mono text-xs text-rose-700">[${esc(d.type)}] ${esc(d.path)}: expected ${esc(JSON.stringify(d.expected))}, got ${esc(JSON.stringify(d.actual))}</div>`).join('')}</div>`
        : `<div class="p-4 rounded-xl bg-zinc-50 border border-zinc-200 text-xs text-zinc-600">Struktur payload sesuai dengan Baseline Schema project.</div>`;

      document.getElementById('baseline-schema-view').textContent = JSON.stringify(baselineSchema || {}, null, 2);
      document.getElementById('ai-analysis-result').classList.add('hidden');
    }

    // AI Settings Save Handler
    document.getElementById('btn-save-ai-settings').addEventListener('click', async () => {
      const keys = {};
      document.querySelectorAll('.ai-key-field').forEach((inp) => {
        if (inp.value.trim() !== '') keys[inp.dataset.providerKey] = inp.value.trim();
      });

      const res = await api('/dashboard/api/ai-settings', 'POST', {
        active_provider: document.getElementById('ai-active-provider').value,
        keys,
        custom_base_url: document.getElementById('ai-custom-base').value.trim() || null,
        custom_model: document.getElementById('ai-custom-model').value.trim() || null,
      });

      if (res.ok) {
        Object.entries(res.masked_keys || {}).forEach(([k, masked]) => {
          const b = document.getElementById(`badge-key-${k}`);
          const del = document.getElementById(`btn-del-key-${k}`);
          const prev = document.getElementById(`masked-preview-${k}`);
          if (b && masked) {
            b.textContent = '✓ Tersimpan';
            b.className = 'text-[11px] font-mono px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200';
            del?.classList.remove('hidden');
            if (prev) { prev.textContent = masked; prev.classList.remove('hidden'); }
          }
        });
        document.querySelectorAll('.ai-key-field').forEach((inp) => (inp.value = ''));
        const toast = document.getElementById('ai-save-toast');
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2500);
      }
    });

    window.deleteAiKey = async function(provider) {
      if (!confirm(`Hapus API Key "${provider}" dari database?`)) return;
      const res = await api(`/dashboard/api/ai-settings/${provider}`, 'DELETE');
      if (res.ok) {
        const b = document.getElementById(`badge-key-${provider}`);
        const del = document.getElementById(`btn-del-key-${provider}`);
        const prev = document.getElementById(`masked-preview-${provider}`);
        if (b) {
          b.textContent = provider === 'custom' ? 'Opsional' : 'Belum diisi';
          b.className = 'text-[11px] font-mono px-2 py-0.5 rounded bg-zinc-100 text-zinc-500';
        }
        del?.classList.add('hidden');
        if (prev) { prev.textContent = ''; prev.classList.add('hidden'); }
        document.getElementById('ai-active-provider').value = res.active_provider;
      }
    };

    // AI Error Explainer Handler (Clean formatting — zero raw ** markdown slop!)
    function formatAiText(raw) {
      const escaped = esc(raw);
      return escaped
        .replace(/\*\*(.+?)\*\*/g, '<strong class="font-semibold text-zinc-950">$1</strong>')
        .replace(/\*([^*]+?)\*/g, '<span>$1</span>')
        .replace(/`([^`]+?)`/g, '<code class="px-1 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-mono text-[11px] text-zinc-900">$1</code>');
    }

    async function runAiAnalysis() {
      if (!activeEvent) return;
      const box = document.getElementById('ai-analysis-result');
      box.classList.remove('hidden');
      box.textContent = 'Menganalisis error & payload dengan AI...';

      const res = await api(`/dashboard/api/events/${activeEvent.id}/analyze-ai`, 'POST', {});
      const header = `<div class="text-[11px] font-mono text-indigo-600 font-semibold mb-2">Model: ${esc(res.mode || 'local')}</div>`;
      box.innerHTML = header + formatAiText(res.analysis || 'Tidak ada hasil analisis.');
    }

    document.getElementById('btn-analyze-ai').addEventListener('click', runAiAnalysis);
    document.getElementById('btn-top-analyze-ai').addEventListener('click', async () => {
      if (!activeEvent) {
        if (lastLoadedEvents.length === 0) {
          alert('Belum ada event. Buka Test Simulator untuk mengirim event dulu!');
          return;
        }
        const preferred = lastLoadedEvents.find((e) => e.has_schema_drift || (e.runs?.[0]?.response_status ?? 500) >= 400) || lastLoadedEvents[0];
        await selectEvent(preferred.id);
      }
      document.querySelector('[data-tab="schema"]').click();
      runAiAnalysis();
    });

    // Real-Time Server-Sent Events (SSE) replacing 5s polling!
    let sseSource = null;
    function connectSSE() {
      if (!activeProject) return;
      if (sseSource) sseSource.close();
      const badge = document.getElementById('sse-badge');

      sseSource = new EventSource(`${engineBaseUrl}/stream/${activeProject.slug}`);
      sseSource.addEventListener('connected', () => {
        badge.textContent = '● SSE LIVE';
        badge.className = 'text-[10px] font-mono px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200';
      });
      sseSource.addEventListener('update', () => {
        loadEvents();
      });
      sseSource.onerror = () => {
        badge.textContent = 'SSE Reconnecting';
        badge.className = 'text-[10px] font-mono px-1.5 py-0.5 rounded bg-amber-50 text-amber-700';
      };
    }

    document.getElementById('project-selector').addEventListener('change', () => {
      setTimeout(connectSSE, 50);
    });

    document.querySelectorAll('.inspector-tab').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('.inspector-tab').forEach((t) => {
          t.classList.remove('border-indigo-600', 'text-indigo-600', 'font-semibold');
          t.classList.add('border-transparent', 'text-zinc-500', 'font-medium');
        });
        tab.classList.add('border-indigo-600', 'text-indigo-600', 'font-semibold');
        tab.classList.remove('border-transparent', 'text-zinc-500', 'font-medium');

        document.querySelectorAll('.tab-panel').forEach((p) => p.classList.add('hidden'));
        document.getElementById(`tab-${tab.dataset.tab}`).classList.remove('hidden');
      });
    });

    syncProjectConfig();
    loadEvents();
    connectSSE();
  </script>
</body>
</html>
