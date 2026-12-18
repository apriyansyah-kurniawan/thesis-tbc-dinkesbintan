@extends('layouts.app')
@section('title', 'Overview & Prediksi')

@section('content')
<!-- Bento Hero & KPI -->
<section class="grid grid-cols-1 md:grid-cols-12 gap-4">
    <div class="md:col-span-5 bg-gradient-to-br from-slate-900 via-slate-800 to-zinc-900 dark:from-emerald-950/80 dark:via-zinc-900 dark:to-zinc-900 text-white p-6 rounded-3xl border border-slate-800 dark:border-emerald-500/30 shadow-lg flex flex-col justify-between">
        <div>
            <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 font-mono text-[11px] font-semibold">
                BEST PERFORMING MODEL
            </span>
            <h2 class="text-2xl font-extrabold tracking-tight mt-3">{{ $data['dataset_info']['best_model'] }}</h2>
            <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
                Kombinasi tren linear <span class="font-mono text-emerald-300">{{ $data['dataset_info']['arima_order'] }}</span> dan koreksi residual non-linear multivariat untuk Dinas Kesehatan Kabupaten Bintan.
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs">
            <span class="text-slate-400">Additive Decomposition</span>
            <span class="font-mono font-bold text-emerald-300 bg-white/5 px-3 py-1 rounded-lg">Ŷ(t) = L̂(t) + N̂(t)</span>
        </div>
    </div>

    <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold text-blue-600 dark:text-blue-400">DATASET</span>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Total Rekam Medis</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $data['dataset_info']['total_rekam_medis'] }}</p>
            </div>
            <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">{{ $data['dataset_info']['periode'] }}</p>
        </div>

        <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold text-indigo-600 dark:text-indigo-400">TIME SERIES</span>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Agregasi Harian</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $data['dataset_info']['total_titik_harian'] }}</p>
            </div>
            <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">Train 80% : Test 20%</p>
        </div>

        <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-mono font-bold text-emerald-600 dark:text-emerald-400">MULTIVARIATE</span>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Faktor Risiko Eksogen</p>
                <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">HIV, DM, Pop</p>
            </div>
            <p class="text-[11px] font-mono text-slate-500 dark:text-zinc-400 mt-4 pt-3 border-t border-slate-100 dark:border-zinc-800">Min-Max Scaling [0, 1]</p>
        </div>
    </div>
</section>

<!-- Main Chart + Live Inference Upload -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-8 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Kurva Komparasi Prediksi vs Aktual</h3>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Perbandingan kinerja ARIMA Tunggal, Hybrid ARIMA-LSTM, dan Hybrid ARIMA-GRU.</p>
            </div>
        </div>
        <div class="h-80">
            <canvas id="predictionChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-4 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
        <div>
            <span class="inline-block px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-mono text-[11px] font-semibold">
                SIMULASI PREDIKSI
            </span>
            <h3 class="text-base font-bold text-slate-900 dark:text-white mt-2">Unggah Data SITB / CSV</h3>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">
                Otomatis dibersihkan & diagregasi harian oleh Python untuk meramalkan kasus TBC ke depan.
            </p>

            <form action="{{ route('predict.csv') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1">File Data (.csv / .xls)</label>
                    <input type="file" name="csv_file" accept=".csv,.txt,.xls,.xlsx" required
                        class="block w-full text-xs text-slate-600 dark:text-zinc-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-900 dark:file:bg-zinc-700 file:text-white border border-slate-200 dark:border-zinc-700 rounded-2xl p-1.5 cursor-pointer bg-slate-50 dark:bg-zinc-800/50">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1">Horizon Prediksi (Hari)</label>
                    <input type="number" name="horizon" value="7" min="1" max="30"
                        class="w-full px-3.5 py-2 text-sm font-mono bg-slate-50 dark:bg-zinc-800/50 border border-slate-200 dark:border-zinc-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs sm:text-sm rounded-2xl transition shadow-md shadow-emerald-600/20 cursor-pointer">
                    Jalankan Prediksi Hybrid →
                </button>
            </form>
        </div>

        @if(session('predictionResult'))
            @php $pred = session('predictionResult'); @endphp
            <div class="mt-4 p-3.5 bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl">
                <p class="text-xs font-bold text-emerald-900 dark:text-emerald-300 mb-2">Hasil Proyeksi:</p>
                <div class="max-h-36 overflow-y-auto">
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
                                    <td class="py-1">{{ $tgl }}</td>
                                    <td class="py-1 text-right text-indigo-700 dark:text-indigo-300">{{ number_format($pred['hybrid_lstm'][$idx] ?? 0, 1) }}</td>
                                    <td class="py-1 text-right font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($pred['hybrid_gru'][$idx] ?? 0, 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    const series = @json($data['chart_series']);
    const ctx = document.getElementById('predictionChart').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 300);
    grad.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
    grad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: series.labels,
            datasets: [
                { label: 'Data Aktual TBC', data: series.aktual, borderColor: '#64748b', backgroundColor: '#64748b', borderWidth: 2.5, pointRadius: 3, tension: 0.35 },
                { label: 'ARIMA Tunggal', data: series.arima, borderColor: '#f59e0b', borderDash: [5, 5], borderWidth: 2, pointRadius: 2, tension: 0.35 },
                { label: 'Hybrid ARIMA-LSTM', data: series.hybrid_lstm, borderColor: '#6366f1', borderWidth: 2, pointRadius: 2, tension: 0.35 },
                { label: 'Hybrid ARIMA-GRU', data: series.hybrid_gru, borderColor: '#10b981', backgroundColor: grad, fill: true, borderWidth: 3, pointRadius: 3.5, tension: 0.35 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
            scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(148, 163, 184, 0.15)' } } }
        }
    });
</script>
@endpush