<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Admin Dashboard — HookChronicle</title>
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
  @include('partials.theme-head')
</head>
<body class="bg-[#F4F5F8] text-zinc-950 min-h-screen md:h-screen flex flex-col md:flex-row md:overflow-hidden antialiased">

  <div id="admin-backdrop" class="fixed inset-0 bg-zinc-950/35 z-30 hidden md:hidden"></div>

  <!-- Dedicated Admin Navigation Sidebar (Smooth Mini-Icon Mode!) -->
  <aside id="admin-sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 md:w-64 bg-white border-r border-zinc-200/90 flex flex-col justify-between shrink-0 transition-all duration-300 ease-in-out -translate-x-full md:translate-x-0 overflow-hidden">
    <div class="w-full">
      <div id="admin-brand-header" class="h-14 px-5 border-b border-zinc-200/80 flex items-center justify-between transition-all">
        <div class="flex items-center gap-2">
          <span class="nav-text shrink-0">@include('partials.theme-toggle')</span>
          <a href="{{ route('home') }}" title="HookChronicle Admin" class="flex items-center gap-2 font-semibold text-zinc-950 text-sm tracking-tight">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="shrink-0">
              <rect x="2.5" y="2.5" width="19" height="19" rx="5" stroke="currentColor" stroke-width="1.8"/>
              <path d="M8 12.5L10.8 15.2L16.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="nav-text whitespace-nowrap">HookChronicle</span>
          </a>
        </div>
        <span class="nav-text text-[10px] font-mono px-1.5 py-0.5 rounded bg-zinc-950 text-white">ADMIN</span>
      </div>

      <nav class="p-3 flex flex-col gap-1.5">
        <button data-nav="overview" title="Overview & Users" class="admin-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold bg-zinc-950 text-white transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          <span class="nav-text whitespace-nowrap">Overview &amp; Users</span>
        </button>

        <button data-nav="create-account" title="Buat Akun Admin / User" class="admin-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
          <span class="nav-text whitespace-nowrap">Buat Akun</span>
        </button>

        <button data-nav="requests" title="Request Akun" class="admin-nav-btn nav-item flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <span class="flex items-center gap-2.5 min-w-0">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
            <span class="nav-text whitespace-nowrap">Request Akun</span>
          </span>
          @if($pendingUsers->count() > 0)
            <span class="nav-text px-1.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-mono font-bold">{{ $pendingUsers->count() }}</span>
          @endif
        </button>

        <button data-nav="roles" title="Role Access (ON/OFF)" class="admin-nav-btn nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span class="nav-text whitespace-nowrap">Role Access (ON/OFF)</span>
        </button>

        <a href="{{ route('dashboard') }}" title="Buka Live Inspector" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          <span class="nav-text whitespace-nowrap">Buka Live Inspector →</span>
        </a>
      </nav>
    </div>

    <div class="w-full p-3 border-t border-zinc-200/80">
      <div id="admin-user-card" class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80 flex items-center justify-between gap-2 transition-all">
        <div class="nav-text min-w-0">
          <div class="text-xs font-semibold text-zinc-900 truncate">{{ auth()->user()->name }}</div>
          <div class="text-[10px] font-mono text-zinc-500 truncate">{{ auth()->user()->email }}</div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}" class="shrink-0">
          @csrf
          <button type="submit" title="Logout" class="p-1.5 rounded-lg text-zinc-500 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer flex items-center justify-center">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- Right Content Area -->
  <div class="flex-1 flex flex-col min-w-0 min-h-0 pb-20 md:pb-0">
    <!-- Top Bar with Smooth Hamburger -->
    <header class="h-14 bg-white border-b border-zinc-200/90 px-3 sm:px-6 flex items-center justify-between gap-3 shrink-0 sticky top-0 z-20 md:static">
      <div class="flex items-center gap-2.5 min-w-0">
        <!-- Mobile Brand + Theme Toggle -->
        <div class="flex md:hidden items-center gap-1.5 shrink-0">
          @include('partials.theme-toggle')
          <a href="{{ route('home') }}" title="HookChronicle Admin" class="text-zinc-950 flex items-center">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
              <rect x="2.5" y="2.5" width="19" height="19" rx="5" stroke="currentColor" stroke-width="1.8"/>
              <path d="M8 12.5L10.8 15.2L16.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>

        <button id="btn-admin-hamburger" title="Buka / Tutup Navigasi" class="hidden md:inline-flex p-2 rounded-lg border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 hover:text-zinc-950 transition-colors cursor-pointer">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
        </button>
        <span class="text-sm font-semibold text-zinc-900 truncate">Admin Control Center</span>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <span id="perm-toast" class="hidden text-xs font-mono px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
          ✓ Disimpan
        </span>
        <form method="POST" action="{{ route('admin.logout') }}" class="md:hidden shrink-0">
          @csrf
          <button type="submit" title="Logout" class="p-2 rounded-lg bg-zinc-50 border border-zinc-200 text-zinc-600 hover:text-rose-600 flex items-center justify-center cursor-pointer">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </button>
        </form>
      </div>
    </header>

    <main class="flex-1 md:overflow-y-auto p-3.5 sm:p-8 space-y-6 sm:space-y-8">

      <!-- VIEW 1: OVERVIEW & USERS -->
      <div id="admin-view-overview" class="admin-view space-y-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-white rounded-2xl border border-zinc-200/90 p-5">
            <div class="text-[11px] font-mono text-zinc-400 mb-1">TOTAL AKUN</div>
            <div class="text-2xl font-bold text-zinc-950">{{ $users->count() }}</div>
          </div>
          <div class="bg-white rounded-2xl border border-zinc-200/90 p-5">
            <div class="text-[11px] font-mono text-zinc-400 mb-1">ADMIN / USER</div>
            <div class="text-2xl font-bold text-zinc-950">{{ $adminCount }} / {{ $userCount }}</div>
          </div>
          <div class="bg-white rounded-2xl border border-zinc-200/90 p-5">
            <div class="text-[11px] font-mono text-zinc-400 mb-1">TOTAL PROJECTS</div>
            <div class="text-2xl font-bold text-zinc-950">{{ $projectCount }}</div>
          </div>
          <div class="bg-white rounded-2xl border border-zinc-200/90 p-5">
            <div class="text-[11px] font-mono text-zinc-400 mb-1">WEBHOOK EVENTS</div>
            <div class="text-2xl font-bold text-indigo-600">{{ $eventCount }}</div>
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200/90 overflow-hidden">
          <div class="px-4 sm:px-5 py-4 border-b border-zinc-200/80 flex items-center justify-between gap-2">
            <h2 class="text-sm font-semibold text-zinc-900">Daftar Pengguna Terdaftar</h2>
            <span class="hidden sm:inline text-xs font-mono text-zinc-400">MySQL · hookchronicle_db</span>
          </div>

          <!-- Mobile Stacked Cards (< 640px) -->
          <div class="sm:hidden divide-y divide-zinc-200/70">
            @foreach ($users as $u)
              <div class="p-4 space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <div class="font-semibold text-sm text-zinc-900 truncate">{{ $u->name }}</div>
                    <div class="font-mono text-xs text-zinc-500 truncate">{{ $u->email }}</div>
                  </div>
                  <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-mono font-semibold shrink-0 {{ $u->role === 'admin' ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700' }}">
                    {{ strtoupper($u->role) }}
                  </span>
                </div>
                <div class="flex items-center justify-between gap-2 pt-1">
                  <span class="text-[11px] text-zinc-400">{{ $u->created_at?->diffForHumans() }}</span>
                  <div class="flex items-center gap-2">
                    @if($u->isPrimaryAdmin())
                      <span class="inline-flex items-center px-2 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 text-[10px] font-mono font-semibold">
                        Admin Utama · Dilindungi
                      </span>
                    @elseif($u->id !== auth()->id())
                      <button onclick="toggleRole({{ $u->id }})" class="px-2.5 py-1.5 rounded-lg border border-zinc-200 text-xs font-medium cursor-pointer">Ubah Role</button>
                      <button onclick="deleteUser({{ $u->id }}, '{{ addslashes($u->email) }}')" class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-medium cursor-pointer">Hapus</button>
                    @else
                      <span class="text-[11px] font-mono text-zinc-400">Akun Aktif</span>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <!-- Desktop Table (>= 640px) -->
          <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-left text-sm">
              <thead class="bg-zinc-50 border-b border-zinc-200/80 text-xs font-mono text-zinc-500">
                <tr>
                  <th class="px-5 py-3 font-medium">Nama</th>
                  <th class="px-5 py-3 font-medium">Email</th>
                  <th class="px-5 py-3 font-medium">Role</th>
                  <th class="px-5 py-3 font-medium">Terdaftar</th>
                  <th class="px-5 py-3 font-medium text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-zinc-200/70">
                @foreach ($users as $u)
                  <tr class="hover:bg-zinc-50/70">
                    <td class="px-5 py-3.5 font-medium text-zinc-900">{{ $u->name }}</td>
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-600">{{ $u->email }}</td>
                    <td class="px-5 py-3.5">
                      <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-mono font-medium {{ $u->role === 'admin' ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700' }}">
                        {{ strtoupper($u->role) }}
                      </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-zinc-500">{{ $u->created_at?->diffForHumans() }}</td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                      @if($u->isPrimaryAdmin())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 text-[11px] font-mono font-semibold">
                          Admin Utama · Dilindungi
                        </span>
                      @elseif($u->id !== auth()->id())
                        <button onclick="toggleRole({{ $u->id }})" class="px-2.5 py-1 rounded-lg border border-zinc-200 text-xs font-medium hover:bg-zinc-100 cursor-pointer">
                          Ubah Role
                        </button>
                        <button onclick="deleteUser({{ $u->id }}, '{{ addslashes($u->email) }}')" class="px-2.5 py-1 rounded-lg border border-rose-200 text-rose-600 text-xs font-medium hover:bg-rose-50 cursor-pointer">
                          Hapus
                        </button>
                      @else
                        <span class="text-xs font-mono text-zinc-400">Akun Aktif</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- VIEW 2: BUAT AKUN ADMIN / USER -->
      <div id="admin-view-create-account" class="admin-view hidden max-w-xl space-y-5">
        <div>
          <h1 class="text-xl font-bold text-zinc-950">Buat Akun Baru (Admin / User)</h1>
          <p class="text-xs text-zinc-500">Akun yang dibuat langsung dari sini berstatus aktif tanpa perlu persetujuan ulang.</p>
        </div>

        <form id="form-create-user" class="bg-white rounded-2xl border border-zinc-200/90 p-6 space-y-4">
          <div id="create-user-msg" class="hidden p-3 rounded-xl text-xs"></div>

          <div>
            <label for="cu-name" class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Lengkap</label>
            <input id="cu-name" type="text" required placeholder="Contoh: Budi Santoso" class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-50 border border-zinc-200 focus:border-indigo-500 focus:bg-white outline-none text-sm" />
          </div>

          <div>
            <label for="cu-email" class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
            <input id="cu-email" type="email" required placeholder="budi@example.com" class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-50 border border-zinc-200 focus:border-indigo-500 focus:bg-white outline-none text-sm" />
          </div>

          <div>
            <label for="cu-password" class="block text-xs font-semibold text-zinc-700 mb-1.5">Password (min. 8 karakter)</label>
            <input id="cu-password" type="password" required minlength="8" placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-50 border border-zinc-200 focus:border-indigo-500 focus:bg-white outline-none text-sm" />
          </div>

          <div>
            <label for="cu-role" class="block text-xs font-semibold text-zinc-700 mb-1.5">Role Akun</label>
            <select id="cu-role" class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-50 border border-zinc-200 focus:border-indigo-500 focus:bg-white outline-none text-sm font-medium">
              <option value="user">USER (Workspace Standar)</option>
              <option value="admin">ADMIN (Kontrol Penuh)</option>
            </select>
          </div>

          <button type="submit" class="w-full py-2.5 rounded-xl bg-zinc-950 text-white text-sm font-semibold hover:bg-indigo-600 transition-colors cursor-pointer">
            Buat Akun Sekarang
          </button>
        </form>
      </div>

      <!-- VIEW 3: REQUEST AKUN (PERSETUJUAN ADMIN) -->
      <div id="admin-view-requests" class="admin-view hidden space-y-5">
        <div class="flex items-center justify-between gap-4">
          <div>
            <h1 class="text-xl font-bold text-zinc-950">Request Akun Masuk</h1>
            <p class="text-xs text-zinc-500">Daftar pendaftar dari halaman Request Akun yang menunggu persetujuan (Accept) Admin.</p>
          </div>
          <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-mono font-semibold">
            {{ $pendingUsers->count() }} Menunggu
          </span>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200/90 overflow-hidden">
          @if($pendingUsers->isEmpty())
            <div class="p-10 text-center text-xs text-zinc-400">
              Belum ada request akun baru yang menunggu persetujuan.
            </div>
          @else
            <!-- Mobile Stacked Cards (< 640px) -->
            <div class="sm:hidden divide-y divide-zinc-200/70">
              @foreach ($pendingUsers as $pu)
                <div class="p-4 space-y-3">
                  <div>
                    <div class="font-semibold text-sm text-zinc-900">{{ $pu->name }}</div>
                    <div class="font-mono text-xs text-zinc-500">{{ $pu->email }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">{{ $pu->created_at?->diffForHumans() }}</div>
                  </div>
                  <div class="grid grid-cols-2 gap-2">
                    <button onclick="approveRequest({{ $pu->id }})" class="py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold cursor-pointer">
                      ✓ Accept
                    </button>
                    <button onclick="rejectRequest({{ $pu->id }}, '{{ addslashes($pu->email) }}')" class="py-2 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold cursor-pointer">
                      Tolak
                    </button>
                  </div>
                </div>
              @endforeach
            </div>

            <!-- Desktop Table (>= 640px) -->
            <div class="hidden sm:block overflow-x-auto">
              <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 border-b border-zinc-200/80 text-xs font-mono text-zinc-500">
                  <tr>
                    <th class="px-5 py-3 font-medium">Nama</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Waktu Request</th>
                    <th class="px-5 py-3 font-medium text-right">Keputusan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200/70">
                  @foreach ($pendingUsers as $pu)
                    <tr class="hover:bg-zinc-50/70">
                      <td class="px-5 py-3.5 font-medium text-zinc-900">{{ $pu->name }}</td>
                      <td class="px-5 py-3.5 font-mono text-xs text-zinc-600">{{ $pu->email }}</td>
                      <td class="px-5 py-3.5 text-xs text-zinc-500">{{ $pu->created_at?->diffForHumans() }}</td>
                      <td class="px-5 py-3.5 text-right space-x-2">
                        <button onclick="approveRequest({{ $pu->id }})" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 cursor-pointer">
                          ✓ Accept
                        </button>
                        <button onclick="rejectRequest({{ $pu->id }}, '{{ addslashes($pu->email) }}')" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 text-xs font-semibold hover:bg-rose-50 cursor-pointer">
                          Tolak
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      <!-- VIEW 4: ROLE ACCESS CONTROL (ON / OFF TOGGLES) -->
      <div id="admin-view-roles" class="admin-view hidden max-w-3xl space-y-5">
        <div>
          <h1 class="text-xl font-bold text-zinc-950">Role Access Control (Role: USER)</h1>
          <p class="text-xs text-zinc-500">Geser saklar ON/OFF di bawah untuk langsung mengizinkan atau mengunci fitur tertentu bagi akun dengan role <strong>USER</strong>.</p>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200/90 divide-y divide-zinc-200/80">
          @php
            $permItems = [
              ['key' => 'can_create_project', 'title' => 'Buat Project Webhook Baru', 'desc' => 'Mengizinkan user membuat endpoint & project baru lewat tombol + Project.'],
              ['key' => 'can_replay', 'title' => 'Quick Replay & Edit Replay', 'desc' => 'Mengizinkan user memutar ulang atau mengedit payload webhook ke target lokal.'],
              ['key' => 'can_stress_test', 'title' => 'Batch Stress Test (5x–20x)', 'desc' => 'Mengizinkan user menjalankan pengujian idempotency paralel via Python FastAPI.'],
              ['key' => 'can_delete_events', 'title' => 'Hapus Event Webhook', 'desc' => 'Mengizinkan user menghapus event satu-persatu maupun hapus semua event.'],
              ['key' => 'can_use_live_shooter', 'title' => 'Live Webhook Shooter (:8001)', 'desc' => 'Mengizinkan user menembak HTTP request langsung ke Python FastAPI dari browser.'],
            ];
          @endphp

          @foreach ($permItems as $item)
            <div class="p-5 flex items-center justify-between gap-4">
              <div>
                <div class="text-sm font-semibold text-zinc-900">{{ $item['title'] }}</div>
                <p class="text-xs text-zinc-500 mt-0.5">{{ $item['desc'] }}</p>
              </div>
              <label class="relative inline-flex items-center cursor-pointer shrink-0">
                <input
                  type="checkbox"
                  class="sr-only peer perm-toggle"
                  data-key="{{ $item['key'] }}"
                  {{ $userPermissions->{$item['key']} ? 'checked' : '' }}
                />
                <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:bg-emerald-500 transition-colors after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
              </label>
            </div>
          @endforeach
        </div>
      </div>

    </main>
  </div>

  <!-- Fixed Mobile Bottom Navigation Bar (< 768px) -->
  <nav class="mobile-bottom-nav md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-zinc-200/90 px-1 pt-1.5 pb-safe flex items-center justify-around">
    <button type="button" data-nav="overview" class="admin-mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-semibold text-indigo-600 cursor-pointer min-w-[54px]">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      <span>Users</span>
    </button>
    <button type="button" data-nav="create-account" class="admin-mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[54px]">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
      <span>Buat Akun</span>
    </button>
    <button type="button" data-nav="requests" class="admin-mobile-nav-btn relative flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[54px]">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
      <span>Request</span>
      @if($pendingUsers->count() > 0)
        <span class="absolute top-0.5 right-2 px-1 min-w-[14px] h-[14px] rounded-full bg-amber-500 text-white text-[9px] font-mono font-bold flex items-center justify-center">{{ $pendingUsers->count() }}</span>
      @endif
    </button>
    <button type="button" data-nav="roles" class="admin-mobile-nav-btn flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 cursor-pointer min-w-[54px]">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <span>Role</span>
    </button>
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-2 rounded-lg text-[10px] font-medium text-zinc-500 min-w-[54px]">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      <span>Inspector</span>
    </a>
  </nav>

  <script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    // Smooth Hamburger Toggle (Icon-Only Centered Mode on Desktop!)
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-backdrop');
    const brandHeader = document.getElementById('admin-brand-header');
    const userCard = document.getElementById('admin-user-card');
    let desktopOpen = true;

    function applyAdminSidebarMode() {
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

    document.getElementById('btn-admin-hamburger').addEventListener('click', () => {
      if (window.innerWidth < 768) {
        const closed = sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full', !closed);
        backdrop.classList.toggle('hidden', !closed);
      } else {
        desktopOpen = !desktopOpen;
        applyAdminSidebarMode();
      }
    });

    backdrop.addEventListener('click', () => {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    });

    // Admin Nav Switcher (Preserves Icon-Only Centered Mode + Mobile Bottom Bar!)
    function switchAdminNav(target) {
      document.querySelectorAll('.admin-view').forEach((v) => v.classList.add('hidden'));
      document.getElementById(`admin-view-${target}`).classList.remove('hidden');

      document.querySelectorAll('.admin-nav-btn').forEach((b) => {
        const centerClasses = desktopOpen ? 'px-3' : 'justify-center px-0';
        if (b.dataset.nav === target) {
          b.className = `admin-nav-btn nav-item flex items-center gap-2.5 ${centerClasses} py-2.5 rounded-xl text-xs font-semibold bg-zinc-950 text-white transition-all cursor-pointer`;
        } else {
          b.className = `admin-nav-btn nav-item flex items-center gap-2.5 ${centerClasses} py-2.5 rounded-xl text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-all cursor-pointer`;
        }
      });

      document.querySelectorAll('.admin-mobile-nav-btn').forEach((b) => {
        if (b.dataset.nav === target) {
          b.classList.add('text-indigo-600', 'font-semibold');
          b.classList.remove('text-zinc-500', 'font-medium');
        } else {
          b.classList.remove('text-indigo-600', 'font-semibold');
          b.classList.add('text-zinc-500', 'font-medium');
        }
      });

      if (window.innerWidth < 768) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    }
    document.querySelectorAll('.admin-nav-btn, .admin-mobile-nav-btn').forEach((btn) => {
      btn.addEventListener('click', () => switchAdminNav(btn.dataset.nav));
    });

    // Role Access ON/OFF Toggles
    const toast = document.getElementById('perm-toast');
    document.querySelectorAll('.perm-toggle').forEach((toggle) => {
      toggle.addEventListener('change', async () => {
        const payload = { [toggle.dataset.key]: toggle.checked };
        const res = await fetch('/admin/permissions', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
          },
          body: JSON.stringify(payload),
        });
        if (res.ok) {
          toast.classList.remove('hidden');
          setTimeout(() => toast.classList.add('hidden'), 1800);
        }
      });
    });

    window.toggleRole = async function(id) {
      const res = await fetch(`/admin/users/${id}/toggle-role`, {
        method: 'PATCH',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      });
      if (res.ok) {
        location.reload();
      } else {
        const data = await res.json().catch(() => ({}));
        alert(data.message || 'Gagal mengubah role.');
      }
    };

    window.deleteUser = async function(id, email) {
      if (!confirm(`Hapus akun "${email}" secara permanen?`)) return;
      const res = await fetch(`/admin/users/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      });
      if (res.ok) {
        location.reload();
      } else {
        const data = await res.json().catch(() => ({}));
        alert(data.message || 'Gagal menghapus akun.');
      }
    };

    document.getElementById('form-create-user')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = document.getElementById('create-user-msg');
      msg.classList.add('hidden');

      const res = await fetch('/admin/users', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({
          name: document.getElementById('cu-name').value.trim(),
          email: document.getElementById('cu-email').value.trim(),
          password: document.getElementById('cu-password').value,
          role: document.getElementById('cu-role').value,
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok) {
        msg.className = 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs';
        msg.textContent = `Akun ${data.user?.email || ''} (${data.user?.role || ''}) berhasil dibuat! Memuat ulang...`;
        msg.classList.remove('hidden');
        setTimeout(() => location.reload(), 900);
      } else {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal membuat akun.');
        msg.className = 'p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs';
        msg.textContent = firstErr;
        msg.classList.remove('hidden');
      }
    });

    window.approveRequest = async function(id) {
      const res = await fetch(`/admin/users/${id}/approve`, {
        method: 'PATCH',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      });
      if (res.ok) location.reload();
    };

    window.rejectRequest = async function(id, email) {
      if (!confirm(`Tolak dan hapus request akun "${email}"?`)) return;
      const res = await fetch(`/admin/users/${id}/reject`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      });
      if (res.ok) location.reload();
    };
  </script>
</body>
</html>
