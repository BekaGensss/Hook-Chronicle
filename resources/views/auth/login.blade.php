<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — HookChronicle</title>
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
      mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 30%, transparent 100%);
      -webkit-mask-image: radial-gradient(ellipse 75% 65% at 50% 35%, #000 30%, transparent 100%);
    }
  </style>
  @include('partials.theme-head')
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-zinc-900 selection:text-white">

  <div class="fixed inset-0 hairline-grid pointer-events-none z-0"></div>

  <header class="relative z-10 max-w-6xl w-full mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-2">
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

    <a href="{{ route('home') }}" class="text-xs font-medium text-zinc-500 hover:text-zinc-950 transition-colors">
      ← Kembali ke Beranda
    </a>
  </header>

  <main class="relative z-10 px-4 py-6 sm:py-10 flex items-center justify-center">
    <div class="w-full max-w-[420px] bg-white rounded-2xl border border-zinc-200/90 shadow-[0_12px_36px_-12px_rgba(9,9,11,0.08)] p-5 sm:p-8">
      <div class="flex items-center justify-between mb-6">
        <div>
          <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1">Workspace Access</p>
          <h1 class="text-2xl font-bold tracking-tight text-zinc-950">Masuk ke HookChronicle</h1>
        </div>
        <div class="w-10 h-10 rounded-xl bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-700 shrink-0">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
        </div>
      </div>

      @if (session('status'))
        <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-700">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
          <label for="email" class="block text-xs font-medium text-zinc-700 mb-1.5">Email</label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            placeholder="nama@email.com"
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 border border-zinc-200 focus:border-zinc-900 focus:bg-white outline-none text-sm transition-colors"
          />
        </div>

        <div>
          <label for="password" class="block text-xs font-medium text-zinc-700 mb-1.5">Password</label>
          <input
            id="password"
            type="password"
            name="password"
            required
            placeholder="••••••••"
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 border border-zinc-200 focus:border-zinc-900 focus:bg-white outline-none text-sm transition-colors"
          />
        </div>

        <div class="flex items-center justify-between pt-1">
          <label class="inline-flex items-center gap-2 text-xs text-zinc-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
            <span>Ingat saya</span>
          </label>
          <a href="{{ route('admin.login') }}" class="text-xs text-zinc-500 hover:text-zinc-900 transition-colors">
            Admin Portal →
          </a>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-zinc-950 text-white text-sm font-medium hover:bg-zinc-800 transition-colors cursor-pointer">
          Masuk ke Workspace
        </button>
      </form>

      <p class="text-center text-xs text-zinc-500 mt-6 pt-5 border-t border-zinc-100">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-zinc-950 hover:underline">Request Akun di sini</a>
      </p>
    </div>
  </main>

  <footer class="relative z-10 py-6 text-center text-xs text-zinc-400">
    © {{ date('Y') }} HookChronicle · Laravel 13 + MySQL
  </footer>
</body>
</html>
