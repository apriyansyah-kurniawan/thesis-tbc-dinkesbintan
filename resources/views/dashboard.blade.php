<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BintanTB Forecast AI — Hybrid ARIMA-LSTM & ARIMA-GRU</title>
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
        .glass-card {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-[#F6F8FB] dark:bg-[#09090B] text-slate-800 dark:text-zinc-100 font-sans antialiased transition-colors duration-300 selection:bg-emerald-500 selection:text-white">

    <!-- Subtle Ambient Gradient Glow -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-emerald-400/15 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute top-1/3 -left-40 w-96 h-96 rounded-full bg-indigo-400/15 dark:bg-indigo-500/10 blur-3xl"></div>
    </div>

    <!-- Floating Glass Navbar -->
    <header class="sticky top-0 z-40 px-4 sm:px-6 lg:px-8 pt-4">
        <nav class="max-w-7xl mx-auto glass-card bg-white/80 dark:bg-zinc-900/80 border border-slate-200/80 dark:border-zinc-800 rounded-2xl px-5 py-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-bold shadow-md shadow-emerald-500/20">
                    TB
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">
                            BintanTB<span class="text-emerald-600 dark:text-emerald-400">.forecast</span>
                        </h1>
                        <span class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-mono font-semibold rounded-md bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 border border-slate-200 dark:border-zinc-700">
                            HYBRID-ML v2.0
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Komparasi ARIMA-LSTM & ARIMA-GRU • Dinkes Kab. Bintan</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                @if($isLiveModel)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Python Engine Active
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/30">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Preview Mode
                    </span>
                @endif

                <!-- Theme Toggle -->
                <button id="themeToggle" type="button" aria-label="Toggle Dark Mode"
                    class="p-2 rounded-xl bg-slate-100 dark:bg-zinc-800 hover:bg-slate-200 dark:hover:bg-zinc-700 text-slate-700 dark:text-zinc-300 transition cursor-pointer">
                    <svg id="sunIcon" class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg id="moonIcon" class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-7">

        @if(session('error'))
            <div class="bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 p-4 rounded-2xl text-rose-800 dark:text-rose-200 text-sm flex items-start gap-3">
                <span class="font-mono font-bold px-2 py-0.5 bg-rose-200/70 dark:bg-rose-800 rounded-md text-xs">ERR</span>
                <div>
                    <p class="font-bold">Eksekusi Gagal</p>
                    <p class="text-xs mt-0.5 opacity-90">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- BENTO ROW 1: Key Metrics & Hero Winner Card -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <!-- Hero Card: Best Architecture -->
            <div class="md:col-span-5 bg-gradient-to-br from-slate-900 via-slate-800 to-zinc-900 dark:from-emerald-950/80 dark:via-zinc-900 dark:to-zinc-900 text-white p-6 rounded-3xl border border-slate-800 dark:border-emerald-500/30 shadow-lg relative overflow-hidden flex flex-col justify-between">
                <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none">
                    <svg class="w-44 h-44" viewBox="0 0 200 200" fill="none"><circle cx="150" cy="150" r="100" stroke="white" stroke-width="24"/></svg>
                </div>
                <div>
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 font-mono text-[11px] font-semibold tracking-wide">
                        OPTIMAL ARCHITECTURE
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-3">
                        {{ $data['dataset_info']['best_model'] }}
                    </h2>
                    <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
                        Menggabungkan ekstraksi tren linear <span class="font-mono text-emerald-300">{{ $data['dataset_info']['arima_order'] }}</span> dengan koreksi residual non-linear multivariat (HIV, Diabetes Mellitus, Kepadatan Penduduk).
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Formula Hybrid</span>
                    <span class="font-mono font-bold text-emerald-300 bg-white/5 px-3 py-1 rounded-lg">Ŷ(t) = L̂(t) + N̂(t)</span>
                </div>
            </div>

            <!-- 3 Bento Info Cards -->
            <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-mono font-bold text-xs mb-3">
                            DATA
                        </div>
                        <p class="text-xs font-medium text-slate-500 dark:text-zinc-400">Rekam Medis Dinkes</p>
                        <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $data['dataset_info']['total_rekam_medis'] }}</p>
                    </div>
                    <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">
                        {{ $data['dataset_info']['periode'] }}
                    </p>
                </div>

                <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-mono font-bold text-xs mb-3">
                            80:20
                        </div>
                        <p class="text-xs font-medium text-slate-500 dark:text-zinc-400">Deret Waktu Harian</p>
                        <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $data['dataset_info']['total_titik_harian'] }}</p>
                    </div>
                    <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">
                        Min-Max Scaling [0, 1]
                    </p>
                </div>

                <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-mono font-bold text-xs mb-3">
                            4 VAR
                        </div>
                        <p class="text-xs font-medium text-slate-500 dark:text-zinc-400">Fitur Multivariate</p>
                        <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">TBC, HIV, DM, Pop</p>
                    </div>
                    <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">
                        Sliding Window Lookback
                    </p>
                </div>
            </div>
        </section>

        <!-- BENTO ROW 2: Interactive Charts -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Kurva Komparasi Prediksi vs Aktual</h3>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">Klik legenda di atas grafik untuk mengisolasi masing-masing model.</p>
                    </div>
                    <span class="font-mono text-[11px] px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 self-start">
                        Test Set Evaluation
                    </span>
                </div>
                <div class="h-80">
                    <canvas id="predictionChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Kovariat Faktor Risiko</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 mb-5">Dinamika harian komorbiditas HIV & Diabetes Mellitus.</p>
                </div>
                <div class="h-72">
                    <canvas id="riskChart"></canvas>
                </div>
            </div>
        </section>

        <!-- BENTO ROW 3: Decomposition Flow (Y = L + N) -->
        <section class="bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Bedah Mekanisme Koreksi Residual</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Sampel pengujian titik ekstrem: <span class="font-semibold text-slate-700 dark:text-zinc-200">{{ $data['decomposition_sample']['tanggal'] }}</span></p>
                </div>
                <span class="font-mono text-xs px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 font-semibold self-start">
                    Aktual: {{ $data['decomposition_sample']['aktual'] }} Kasus
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-5 rounded-2xl bg-slate-50 dark:bg-zinc-800/60 border border-slate-200/70 dark:border-zinc-700/70">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-mono font-bold uppercase text-amber-600 dark:text-amber-400">01 • Linear L̂(t)</span>
                        <span class="text-[11px] font-mono text-slate-400">ARIMA</span>
                    </div>
                    <p class="text-3xl font-extrabold font-mono text-slate-900 dark:text-white mt-2">{{ $data['decomposition_sample']['linear_arima'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">
                        Selisih residual <span class="font-mono font-semibold text-slate-700 dark:text-zinc-200">e(t) = +{{ $data['decomposition_sample']['residual_et'] }}</span> diteruskan ke jaringan saraf.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-indigo-50/60 dark:bg-indigo-950/30 border border-indigo-200/70 dark:border-indigo-500/30">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-mono font-bold uppercase text-indigo-600 dark:text-indigo-400">02A • Hybrid LSTM</span>
                        <span class="text-[11px] font-mono text-indigo-500">+{{ $data['decomposition_sample']['koreksi_lstm'] }}</span>
                    </div>
                    <p class="text-3xl font-extrabold font-mono text-indigo-950 dark:text-indigo-200 mt-2">{{ $data['decomposition_sample']['hasil_hybrid_lstm'] }}</p>
                    <p class="text-xs text-indigo-700/80 dark:text-indigo-300/80 mt-2 font-mono">
                        {{ $data['decomposition_sample']['linear_arima'] }} + {{ $data['decomposition_sample']['koreksi_lstm'] }} (Stacked LSTM)
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-300/80 dark:border-emerald-500/40 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-mono font-bold uppercase text-emerald-700 dark:text-emerald-400">02B • Hybrid GRU</span>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-500 text-white text-[10px] font-mono font-bold">BEST FIT</span>
                    </div>
                    <p class="text-3xl font-extrabold font-mono text-emerald-950 dark:text-emerald-200 mt-2">{{ $data['decomposition_sample']['hasil_hybrid_gru'] }}</p>
                    <p class="text-xs text-emerald-800/80 dark:text-emerald-300/80 mt-2 font-mono">
                        {{ $data['decomposition_sample']['linear_arima'] }} + {{ $data['decomposition_sample']['koreksi_gru'] }} (Stacked GRU)
                    </p>
                </div>
            </div>
        </section>

        <!-- BENTO ROW 4: Evaluation Table + CSV Upload Simulator -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Metrics Table -->
            <div class="lg:col-span-7 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Matriks Perbandingan Performa Model</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">Komparasi pendekatan Univariate vs Multivariate pada data uji.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs sm:text-sm text-left">
                        <thead>
                            <tr class="text-[11px] font-mono uppercase text-slate-500 dark:text-zinc-400 border-b border-slate-200 dark:border-zinc-800">
                                <th class="py-3 pr-3">Model</th>
                                <th class="py-3 px-2">Input</th>
                                <th class="py-3 px-2 text-right">MAE</th>
                                <th class="py-3 px-2 text-right">MSE</th>
                                <th class="py-3 px-2 text-right">RMSE</th>
                                <th class="py-3 pl-2 text-right">MAPE</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/80">
                            @foreach($data['metrics_comparison'] as $row)
                                @php $isBest = str_contains($row['model'], 'GRU') && str_contains($row['pendekatan'], 'Multivariate'); @endphp
                                <tr class="{{ $isBest ? 'bg-emerald-50/70 dark:bg-emerald-500/10 font-semibold' : 'hover:bg-slate-50 dark:hover:bg-zinc-800/40' }} transition">
                                    <td class="py-3 pr-3 text-slate-900 dark:text-zinc-100">
                                        {{ $row['model'] }}
                                        @if($isBest)
                                            <span class="ml-1.5 inline-block px-1.5 py-0.5 text-[9px] font-mono bg-emerald-600 text-white rounded">TOP</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-2 text-slate-500 dark:text-zinc-400 text-xs">{{ $row['pendekatan'] }}</td>
                                    <td class="py-3 px-2 text-right font-mono">{{ number_format($row['mae'], 3) }}</td>
                                    <td class="py-3 px-2 text-right font-mono">{{ number_format($row['mse'], 3) }}</td>
                                    <td class="py-3 px-2 text-right font-mono">{{ number_format($row['rmse'], 3) }}</td>
                                    <td class="py-3 pl-2 text-right font-mono">
                                        <span class="px-2 py-0.5 rounded-lg text-xs font-bold {{ $row['mape'] < 5 ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300' }}">
                                            {{ number_format($row['mape'], 2) }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CSV Upload Inference Card -->
            <div class="lg:col-span-5 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-mono text-[11px] font-semibold">
                        LIVE INFERENCE
                    </span>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mt-2">Uji Prediksi CSV Dinkes</h3>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">
                        Unggah dataset CSV baru (auto-cleaning & agregasi harian oleh Python) untuk meramalkan tren kasus TBC berikutnya.
                    </p>

                    <form action="{{ route('predict.csv') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">Dataset CSV (.csv)</label>
                            <input type="file" name="csv_file" accept=".csv,.txt" required
                                class="block w-full text-xs text-slate-600 dark:text-zinc-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-900 dark:file:bg-zinc-700 file:text-white hover:file:bg-slate-700 border border-slate-200 dark:border-zinc-700 rounded-2xl p-1.5 cursor-pointer bg-slate-50 dark:bg-zinc-800/50">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">Horizon Peramalan (Hari)</label>
                            <input type="number" name="horizon" value="7" min="1" max="30"
                                class="w-full px-3.5 py-2 text-sm font-mono bg-slate-50 dark:bg-zinc-800/50 border border-slate-200 dark:border-zinc-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <button type="submit"
                            class="w-full py-3 px-5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs sm:text-sm rounded-2xl transition shadow-md shadow-emerald-600/20 cursor-pointer">
                            Jalankan Model Hybrid →
                        </button>
                    </form>
                </div>

                @if(session('predictionResult'))
                    @php $pred = session('predictionResult'); @endphp
                    <div class="mt-5 p-4 bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl">
                        <p class="text-xs font-bold text-emerald-900 dark:text-emerald-300 mb-2">Proyeksi {{ count($pred['dates'] ?? []) }} Hari ke Depan:</p>
                        <div class="max-h-40 overflow-y-auto">
                            <table class="min-w-full text-[11px] font-mono text-left">
                                <thead class="text-emerald-800 dark:text-emerald-400 border-b border-emerald-200 dark:border-emerald-800">
                                    <tr>
                                        <th class="py-1">Tanggal</th>
                                        <th class="py-1 text-right">LSTM</th>
                                        <th class="py-1 text-right">GRU</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-emerald-200/60 dark:divide-emerald-800/60">
                                    @foreach(($pred['dates'] ?? []) as $idx => $tgl)
                                        <tr>
                                            <td class="py-1.5">{{ $tgl }}</td>
                                            <td class="py-1.5 text-right text-indigo-700 dark:text-indigo-300">{{ number_format($pred['hybrid_lstm'][$idx] ?? 0, 1) }}</td>
                                            <td class="py-1.5 text-right font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($pred['hybrid_gru'][$idx] ?? 0, 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </section>

    </main>

    <script>
        // Dark Mode Toggle Logic
        const htmlEl = document.documentElement;
        const themeToggle = document.getElementById('themeToggle');
        if (localStorage.getItem('theme') === 'dark') htmlEl.classList.add('dark');

        themeToggle.addEventListener('click', () => {
            htmlEl.classList.toggle('dark');
            localStorage.setItem('theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
        });

        // Chart Setup with Area Gradients
        const series = @json($data['chart_series']);
        const ctxPred = document.getElementById('predictionChart').getContext('2d');

        const gradGru = ctxPred.createLinearGradient(0, 0, 0, 300);
        gradGru.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
        gradGru.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(ctxPred, {
            type: 'line',
            data: {
                labels: series.labels,
                datasets: [
                    {
                        label: 'Data Aktual TBC',
                        data: series.aktual,
                        borderColor: '#64748b',
                        backgroundColor: '#64748b',
                        borderWidth: 2.5,
                        pointRadius: 3,
                        tension: 0.35
                    },
                    {
                        label: 'ARIMA Tunggal',
                        data: series.arima,
                        borderColor: '#f59e0b',
                        borderDash: [5, 5],
                        borderWidth: 2,
                        pointRadius: 2,
                        tension: 0.35
                    },
                    {
                        label: 'Hybrid ARIMA-LSTM',
                        data: series.hybrid_lstm,
                        borderColor: '#6366f1',
                        borderWidth: 2,
                        pointRadius: 2,
                        tension: 0.35
                    },
                    {
                        label: 'Hybrid ARIMA-GRU',
                        data: series.hybrid_gru,
                        borderColor: '#10b981',
                        backgroundColor: gradGru,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 3.5,
                        tension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 11 } } }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { border: { dash: [4, 4] }, grid: { color: 'rgba(148, 163, 184, 0.15)' } }
                }
            }
        });

        new Chart(document.getElementById('riskChart'), {
            type: 'bar',
            data: {
                labels: series.labels,
                datasets: [
                    { label: 'Kasus HIV', data: series.hiv, backgroundColor: '#f43f5e', borderRadius: 8 },
                    { label: 'Kasus DM', data: series.dm, backgroundColor: '#8b5cf6', borderRadius: 8 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 11 } } }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { border: { dash: [4, 4] }, grid: { color: 'rgba(148, 163, 184, 0.15)' } }
                }
            }
        });
    </script>
</body>
</html>