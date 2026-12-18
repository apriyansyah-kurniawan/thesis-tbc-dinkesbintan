<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GEBRAK TBC! ') — Gerakan Bersama Temukan TBC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
    </style>
</head>
<body class="bg-[#F6F8FB] dark:bg-[#09090B] text-slate-800 dark:text-zinc-100 font-sans antialiased transition-colors duration-300 selection:bg-emerald-500 selection:text-white">

    <!-- Ambient Glow -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-emerald-400/15 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute top-1/3 -left-40 w-96 h-96 rounded-full bg-indigo-400/15 dark:bg-indigo-500/10 blur-3xl"></div>
    </div>

    <!-- Floating Glass Navbar + 3-Page Navigation -->
    <header class="sticky top-0 z-40 px-4 sm:px-6 lg:px-8 pt-4">
        <nav class="max-w-7xl mx-auto glass-card bg-white/85 dark:bg-zinc-900/85 border border-slate-200/80 dark:border-zinc-800 rounded-2xl px-5 py-3 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('overview') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-emerald-500/20">
                    TB
                </div>
                <div>
                    <h1 class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white leading-none">
                        GEBRAK TBC! - <span class="text-emerald-600 dark:text-emerald-400">DINAS KESEHATAN KAB.BINTAN</span>
                    </h1>
                    <p class="text-[11px] text-slate-500 dark:text-zinc-400 mt-0.5">Gerakan Bersama Temukan TBC</p>
                </div>
            </a>

            <!-- 3-Page Pill Switcher -->
            <div class="flex items-center bg-slate-100 dark:bg-zinc-800/90 p-1 rounded-xl border border-slate-200/70 dark:border-zinc-700/70 text-xs font-semibold">
                <a href="{{ route('overview') }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('overview') ? 'bg-white dark:bg-zinc-900 text-slate-900 dark:text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-white' }}">
                    01. Overview & Prediksi
                </a>
                <a href="{{ route('dataset') }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('dataset') ? 'bg-white dark:bg-zinc-900 text-slate-900 dark:text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-white' }}">
                    02. Dataset & Faktor Risiko
                </a>
                <a href="{{ route('evaluasi') }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('evaluasi') ? 'bg-white dark:bg-zinc-900 text-slate-900 dark:text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:text-slate-900 dark:hover:text-white' }}">
                    03. Evaluasi & Hybrid Lab
                </a>
            </div>

            <!-- Status & Theme Toggle -->
            <div class="flex items-center gap-2">
                @if($isLiveModel)
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> LIVE MODEL
                    </span>
                @else
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-semibold bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> PREVIEW
                    </span>
                @endif

                <button id="themeToggle" type="button" aria-label="Toggle Dark Mode"
                    class="p-2 rounded-xl bg-slate-100 dark:bg-zinc-800 hover:bg-slate-200 dark:hover:bg-zinc-700 text-slate-700 dark:text-zinc-300 transition cursor-pointer">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">
        @if(session('error'))
            <div class="bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 rounded-2xl text-rose-800 dark:text-rose-200 text-sm flex items-start gap-3">
                <span class="font-mono font-bold px-2 py-0.5 bg-rose-200/70 dark:bg-rose-800 rounded-md text-xs">ERR</span>
                <div>
                    <p class="font-bold">Eksekusi Gagal</p>
                    <p class="text-xs mt-0.5 opacity-90">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        const htmlEl = document.documentElement;
        if (localStorage.getItem('theme') === 'dark') htmlEl.classList.add('dark');
        document.getElementById('themeToggle').addEventListener('click', () => {
            htmlEl.classList.toggle('dark');
            localStorage.setItem('theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
    @stack('scripts')
</body>
</html>