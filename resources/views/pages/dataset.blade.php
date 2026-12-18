@extends('layouts.app')
@section('title', 'Dataset & Faktor Risiko')

@section('content')
<!-- Preprocessing & Stationarity Cards -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <span class="text-[11px] font-mono font-bold text-emerald-600 dark:text-emerald-400">UJI STASIONERITAS (ADF)</span>
        <p class="text-2xl font-extrabold font-mono text-slate-900 dark:text-white mt-2">τ = {{ $data['dataset_info']['adf_stat'] }}</p>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">p-value = <span class="font-mono font-semibold">{{ $data['dataset_info']['adf_pvalue'] }}</span> (&lt; 0.05, Tolak H₀ → Stasioner)</p>
    </div>

    <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <span class="text-[11px] font-mono font-bold text-indigo-600 dark:text-indigo-400">ETIKA & PRIVASI</span>
        <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-2">Anonymized</p>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Penghapusan NIK, Nama, dan Alamat lengkap sebelum agregasi harian.</p>
    </div>

    <div class="bg-white dark:bg-zinc-900/90 p-5 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <span class="text-[11px] font-mono font-bold text-amber-600 dark:text-amber-400">SLIDING WINDOW</span>
        <p class="text-2xl font-extrabold font-mono text-slate-900 dark:text-white mt-2">3D Tensor</p>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Format <span class="font-mono">[samples, timesteps, 4 features]</span> untuk LSTM & GRU.</p>
    </div>
</section>

<!-- Risk Factors Chart + Cleaned Daily Dataset Sample -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-6 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Distribusi Variabel Komorbiditas (HIV & DM)</h3>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Kovariat eksternal yang memengaruhi fluktuasi non-linear kasus TBC.</p>
        <div class="h-72">
            <canvas id="riskChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-6 bg-white dark:bg-zinc-900/90 p-6 rounded-3xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Sampel Dataset Teragregasi Harian</h3>
        <p class="text-xs text-slate-500 dark:text-zinc-400 mb-4">Hasil transformasi register SITB Dinkes Kabupaten Bintan.</p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-xs sm:text-sm text-left font-mono">
                <thead>
                    <tr class="text-[11px] uppercase text-slate-500 dark:text-zinc-400 border-b border-slate-200 dark:border-zinc-800">
                        <th class="py-2.5">Tanggal</th>
                        <th class="py-2.5 text-right">TB_Case</th>
                        <th class="py-2.5 text-right">HIV_Case</th>
                        <th class="py-2.5 text-right">DM_Cases</th>
                        <th class="py-2.5 text-right">Pop_Density</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @foreach(($data['sample_rows'] ?? []) as $r)
                        <tr class="hover:bg-slate-50 dark:hover:bg-zinc-800/40">
                            <td class="py-2.5">{{ $r['tanggal'] }}</td>
                            <td class="py-2.5 text-right font-bold text-emerald-600 dark:text-emerald-400">{{ $r['tb'] }}</td>
                            <td class="py-2.5 text-right">{{ $r['hiv'] }}</td>
                            <td class="py-2.5 text-right">{{ $r['dm'] }}</td>
                            <td class="py-2.5 text-right text-slate-500">{{ $r['pop'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const series = @json($data['chart_series']);
    new Chart(document.getElementById('riskChart'), {
        type: 'bar',
        data: {
            labels: series.labels,
            datasets: [
                { label: 'Kasus HIV (Ko-infeksi)', data: series.hiv, backgroundColor: '#f43f5e', borderRadius: 8 },
                { label: 'Kasus Diabetes Mellitus', data: series.dm, backgroundColor: '#8b5cf6', borderRadius: 8 }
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