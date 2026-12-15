<script>
  (function () {
    try {
      if (localStorage.getItem('hc_theme') === 'dark') {
        document.documentElement.classList.add('dark');
      }
    } catch (e) {}
  })();

  window.toggleHcTheme = function () {
    const isDark = document.documentElement.classList.toggle('dark');
    try {
      localStorage.setItem('hc_theme', isDark ? 'dark' : 'light');
    } catch (e) {}
  };
</script>

<style>
  html.dark {
    color-scheme: dark;
  }

  html.dark,
  html.dark body {
    background-color: #09090B !important;
    color: #F4F4F5 !important;
  }

  /* Responsive helpers & safe-area support for all phones */
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  .pb-safe { padding-bottom: max(0.5rem, env(safe-area-inset-bottom)); }
  @media (max-width: 639px) {
    input:not([type="checkbox"]):not([type="radio"]),
    select,
    textarea {
      font-size: 16px !important;
    }
  }

  /* Show sun in dark mode, moon in light mode */
  .hc-icon-sun { display: none; }
  .hc-icon-moon { display: block; }
  html.dark .hc-icon-sun { display: block; }
  html.dark .hc-icon-moon { display: none; }

  /* Architectural grid backdrop */
  html.dark .hairline-grid {
    background-image:
      linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px) !important;
  }

  /* Sticky translucent header & footer */
  html.dark header.bg-\[\#FAFAFB\]\/85 {
    background-color: rgba(9, 9, 11, 0.88) !important;
  }
  html.dark .bg-white,
  html.dark .bg-white\/60 {
    background-color: #111115 !important;
  }
  html.dark .bg-white\/10,
  html.dark .bg-white\/20 {
    background-color: rgba(255, 255, 255, 0.08) !important;
  }
  html.dark .bg-\[\#FAFAFB\],
  html.dark .bg-\[\#F4F5F8\] {
    background-color: #09090B !important;
  }
  html.dark .bg-zinc-50,
  html.dark .bg-zinc-50\/40,
  html.dark .bg-zinc-50\/70,
  html.dark .bg-zinc-50\/80,
  html.dark .bg-slate-50 {
    background-color: #18181E !important;
  }
  html.dark .bg-zinc-100 {
    background-color: #202028 !important;
  }
  html.dark .bg-zinc-200,
  html.dark .bg-zinc-200\/80 {
    background-color: #2A2A35 !important;
  }

  /* Backdrops */
  html.dark .bg-zinc-950\/35,
  html.dark .bg-zinc-950\/40 {
    background-color: rgba(0, 0, 0, 0.65) !important;
  }

  /* Hover surfaces */
  html.dark .hover\:bg-white:hover {
    background-color: #1A1A22 !important;
  }
  html.dark .hover\:bg-zinc-50:hover,
  html.dark .hover\:bg-zinc-50\/70:hover,
  html.dark .hover\:bg-zinc-100:hover {
    background-color: #22222B !important;
  }

  /* Primary dark buttons, links & active nav pills inverted cleanly in dark mode */
  html.dark button.bg-zinc-950,
  html.dark a.bg-zinc-950,
  html.dark span.bg-zinc-950,
  html.dark button.bg-zinc-900,
  html.dark a.bg-zinc-900,
  html.dark span.bg-zinc-900 {
    background-color: #F4F4F5 !important;
    color: #09090B !important;
  }
  html.dark button.bg-zinc-950 *,
  html.dark a.bg-zinc-950 *,
  html.dark button.bg-zinc-900 *,
  html.dark a.bg-zinc-900 * {
    color: #09090B !important;
  }
  html.dark button.bg-zinc-950:hover,
  html.dark a.bg-zinc-950:hover,
  html.dark button.bg-zinc-900:hover,
  html.dark a.bg-zinc-900:hover {
    background-color: #E4E4E7 !important;
  }

  /* Keep code blocks & dark terminal panels deep dark */
  html.dark pre.bg-zinc-950,
  html.dark textarea.bg-zinc-950,
  html.dark .bg-zinc-950.text-zinc-100 {
    background-color: #050507 !important;
    color: #E4E4E7 !important;
    border: 1px solid #272730 !important;
  }

  /* Borders & Dividers */
  html.dark .border-zinc-100,
  html.dark .border-zinc-200,
  html.dark .border-zinc-200\/70,
  html.dark .border-zinc-200\/80,
  html.dark .border-zinc-200\/90,
  html.dark .border-slate-200 {
    border-color: #272730 !important;
  }
  html.dark .divide-zinc-100 > :not([hidden]) ~ :not([hidden]),
  html.dark .divide-zinc-200 > :not([hidden]) ~ :not([hidden]),
  html.dark .divide-zinc-200\/70 > :not([hidden]) ~ :not([hidden]),
  html.dark .divide-zinc-200\/80 > :not([hidden]) ~ :not([hidden]) {
    border-color: #272730 !important;
  }

  /* Typography */
  html.dark .text-zinc-950,
  html.dark .text-zinc-900,
  html.dark .text-slate-900,
  html.dark .text-indigo-950 {
    color: #F4F4F5 !important;
  }
  html.dark .text-zinc-800 {
    color: #E4E4E7 !important;
  }
  html.dark .text-zinc-700,
  html.dark .text-slate-700,
  html.dark .text-zinc-300 {
    color: #D4D4D8 !important;
  }
  html.dark .text-zinc-600,
  html.dark .text-slate-600 {
    color: #A1A1AA !important;
  }
  html.dark .text-zinc-500,
  html.dark .text-zinc-400 {
    color: #9CA3AF !important;
  }
  html.dark .hover\:text-zinc-950:hover,
  html.dark .hover\:text-zinc-900:hover {
    color: #FFFFFF !important;
  }

  /* Colored Tints & Badges (Zero-clash translucent dark surfaces) */
  html.dark .bg-indigo-50,
  html.dark .bg-indigo-50\/40,
  html.dark .bg-indigo-50\/60,
  html.dark .bg-indigo-50\/50 {
    background-color: rgba(79, 70, 229, 0.16) !important;
  }
  html.dark .border-indigo-200,
  html.dark .border-indigo-200\/80,
  html.dark .border-indigo-400 {
    border-color: rgba(129, 140, 248, 0.35) !important;
  }
  html.dark .text-indigo-600,
  html.dark .text-indigo-700,
  html.dark .text-indigo-700\/80,
  html.dark .text-indigo-800 {
    color: #A5B4FC !important;
  }

  html.dark .bg-emerald-50 {
    background-color: rgba(16, 185, 129, 0.14) !important;
  }
  html.dark .border-emerald-200 {
    border-color: rgba(52, 211, 153, 0.3) !important;
  }
  html.dark .text-emerald-600,
  html.dark .text-emerald-700,
  html.dark .text-emerald-800,
  html.dark .text-emerald-900 {
    color: #6EE7B7 !important;
  }

  html.dark .bg-amber-50,
  html.dark .bg-amber-50\/30 {
    background-color: rgba(245, 158, 11, 0.14) !important;
  }
  html.dark .border-amber-200 {
    border-color: rgba(251, 191, 36, 0.3) !important;
  }
  html.dark .text-amber-600,
  html.dark .text-amber-700,
  html.dark .text-amber-800,
  html.dark .text-amber-900,
  html.dark .text-amber-950 {
    color: #FCD34D !important;
  }

  html.dark .bg-rose-50 {
    background-color: rgba(244, 63, 94, 0.14) !important;
  }
  html.dark .border-rose-200 {
    border-color: rgba(251, 113, 133, 0.3) !important;
  }
  html.dark .text-rose-600,
  html.dark .text-rose-700,
  html.dark .text-rose-800 {
    color: #FDA4AF !important;
  }
  html.dark .hover\:bg-rose-50:hover {
    background-color: rgba(244, 63, 94, 0.22) !important;
  }

  html.dark .bg-purple-50 {
    background-color: rgba(168, 85, 247, 0.14) !important;
  }
  html.dark .border-purple-200 {
    border-color: rgba(192, 132, 252, 0.3) !important;
  }
  html.dark .text-purple-800 {
    color: #D8B4FE !important;
  }

  /* Inputs, Selects & Textareas */
  html.dark input:not([type="checkbox"]):not([type="radio"]),
  html.dark select,
  html.dark textarea {
    background-color: #18181E !important;
    border-color: #2E2E38 !important;
    color: #F4F4F5 !important;
  }
  html.dark input::placeholder,
  html.dark textarea::placeholder {
    color: #71717A !important;
  }
  html.dark input:focus,
  html.dark select:focus,
  html.dark textarea:focus {
    border-color: #818CF8 !important;
    background-color: #14141A !important;
  }

  /* Code tags inside AI output or prose */
  html.dark code {
    background-color: #1E1E26 !important;
    border-color: #30303C !important;
    color: #E4E4E7 !important;
  }

  /* Shadows */
  html.dark .app-window,
  html.dark .shadow-2xl {
    box-shadow: 0 18px 48px -12px rgba(0, 0, 0, 0.65) !important;
  }
</style>
