@extends('layouts.app')
@section('title', 'Evaluasi & Hybrid Lab')

@section('content')
<!-- Residual Decomposition Lab -->
<section class="bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
        <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Dekomposisi Additive Hybrid: Ŷ(t) = L̂(t) + N̂(t)</h2>
            <p class="text-xs text-slate-500 dark:text-zinc-400">Pembuktian koreksi residual non-linear pada <span class="font-semibold">{{ $data['decomposition_sample']['tanggal'] }}</span>.</p>
        </div>
        <span class="font-mono text-xs px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 font-semibold self-start">
            Observasi Aktual: {{ $data['decomposition_sample']['aktual'] }} Kasus
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-slate-50 dark:bg-zinc-800/60 border border-slate-200/70 dark:border-zinc-700/70">
            <span class="text-[11px] font-mono font-bold uppercase text-amber-600 dark:text-amber-400">01 • Linear ARIMA L̂(t)</span>
            <p class="text-3xl font-extrabold font-mono text-slate-900 dark:text-white mt-2">{{ $data['decomposition_sample']['linear_arima'] }}</p>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-2">Residual <span class="font-mono font-semibold">e(t) = +{{ $data['decomposition_sample']['residual_et'] }}</span> diteruskan ke jaringan saraf.</p>
        </div>

        <div class="p-5 rounded-2xl bg-indigo-50/60 dark:bg-indigo-950/30 border border-indigo-200/70 dark:border-indigo-500/30">
            <span class="text-[11px] font-mono font-bold uppercase text-indigo-600 dark:text-indigo-400">02A • Hybrid ARIMA-LSTM</span>
            <p class="text-3xl font-extrabold font-mono text-indigo-950 dark:text-indigo-200 mt-2">{{ $data['decomposition_sample']['hasil_hybrid_lstm'] }}</p>
            <p class="text-xs text-indigo-700/80 dark:text-indigo-300/80 mt-2 font-mono">{{ $data['decomposition_sample']['linear_arima'] }} + {{ $data['decomposition_sample']['koreksi_lstm'] }}</p>
        </div>

        <div class="p-5 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-300/80 dark:border-emerald-500/40">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-mono font-bold uppercase text-emerald-700 dark:text-emerald-400">02B • Hybrid ARIMA-GRU</span>
                <span class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-mono font-bold">OPTIMAL</span>
            </div>
            <p class="text-3xl font-extrabold font-mono text-emerald-950 dark:text-emerald-200 mt-2">{{ $data['decomposition_sample']['hasil_hybrid_gru'] }}</p>
            <p class="text-xs text-emerald-800/80 dark:text-emerald-300/80 mt-2 font-mono">{{ $data['decomposition_sample']['linear_arima'] }} + {{ $data['decomposition_sample']['koreksi_gru'] }}</p>
        </div>
    </div>
</section>

<!-- Metrics Comparison Table + Training/Validation Loss Chart -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-7 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Tabel Evaluasi Akurasi Model (Bab IV)</h3>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Komparasi pendekatan Univariate vs Multivariate pada Testing Set.</p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-xs sm:text-sm text-left">
                <thead>
                    <tr class="text-[11px] font-mono uppercase text-slate-500 dark:text-zinc-400 border-b border-slate-200 dark:border-zinc-800">
                        <th class="py-3 pr-3">Model</th>
                        <th class="py-3 px-2">Pendekatan</th>
                        <th class="py-3 px-2 text-right">MAE</th>
                        <th class="py-3 px-2 text-right">MSE</th>
                        <th class="py-3 px-2 text-right">RMSE</th>
                        <th class="py-3 pl-2 text-right">MAPE</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/80">
                    @foreach($data['metrics_comparison'] as $row)
                        @php $isBest = str_contains($row['model'], 'GRU') && str_contains($row['pendekatan'], 'Multivariate'); @endphp
                        <tr class="{{ $isBest ? 'bg-emerald-50/70 dark:bg-emerald-500/10 font-semibold' : 'hover:bg-slate-50 dark:hover:bg-zinc-800/40' }}">
                            <td class="py-3 pr-3">{{ $row['model'] }}</td>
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

    <div class="lg:col-span-5 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Kurva Konvergensi Training vs Validation Loss</h3>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Bukti regularisasi Early Stopping & Adam Optimizer mencegah overfitting.</p>
        <div class="h-72">
            <canvas id="lossChart"></canvas>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const loss = @json($data['loss_history']);
    new Chart(document.getElementById('lossChart'), {
        type: 'line',
        data: {
            labels: loss.epochs.map(e => 'Ep ' + e),
            datasets: [
                { label: 'LSTM Val Loss', data: loss.lstm_val, borderColor: '#6366f1', borderDash: [4, 4], borderWidth: 2, tension: 0.3 },
                { label: 'GRU Val Loss', data: loss.gru_val, borderColor: '#10b981', borderWidth: 2.5, tension: 0.3 },
                { label: 'GRU Train Loss', data: loss.gru_train, borderColor: '#94a3b8', borderWidth: 1.5, tension: 0.3 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
            scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(148, 163, 184, 0.15)' } } }
        }
    });
</script>
@endpush