<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class ForecastingController extends Controller
{
    private function loadDashboardData(): array
    {
        $resultPath = base_path('ml/evaluation_results.json');

        if (file_exists($resultPath)) {
            return [
                'data' => json_decode(file_get_contents($resultPath), true),
                'isLiveModel' => true,
            ];
        }

        return [
            'data' => $this->getFallbackData(),
            'isLiveModel' => false,
        ];
    }

    public function overview()
    {
        return view('pages.overview', $this->loadDashboardData());
    }

    public function dataset()
    {
        return view('pages.dataset', $this->loadDashboardData());
    }

    public function evaluasi()
    {
        return view('pages.evaluasi', $this->loadDashboardData());
    }

    public function predictCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt,xls,xlsx|max:20480',
            'horizon' => 'nullable|integer|min:1|max:30',
        ]);

        $path = $request->file('csv_file')->store('uploads');
        $fullPath = Storage::path($path);
        $horizon = $request->input('horizon', 7);
        $scriptPath = base_path('ml/predict.py');

        if (!file_exists($scriptPath)) {
            return back()->with('error', 'Script ml/predict.py belum dijalankan. Selesaikan tahap algoritma Python setelah tampilan siap.');
        }

        $result = Process::timeout(120)->run([
            'python3',
            $scriptPath,
            $fullPath,
            (string) $horizon,
        ]);

        if ($result->failed()) {
            return back()->with('error', 'Gagal mengeksekusi Python: ' . $result->errorOutput());
        }

        $predictionOutput = json_decode($result->output(), true);

        if (!$predictionOutput || isset($predictionOutput['error'])) {
            return back()->with('error', $predictionOutput['error'] ?? 'Format output Python tidak valid.');
        }

        return back()->with('predictionResult', $predictionOutput);
    }

    private function getFallbackData(): array
    {
        return [
            'dataset_info' => [
                'periode' => '2021 – 2026 (Dinkes Kab. Bintan)',
                'total_rekam_medis' => '15.304+ Rekam Medis',
                'total_titik_harian' => '1.234+ Hari (Split 80:20)',
                'arima_order' => 'ARIMA (3,1,1)',
                'best_model' => 'Hybrid ARIMA-GRU (Multivariate)',
                'adf_stat' => '-4.6735',
                'adf_pvalue' => '0.0100',
            ],
            'sample_rows' => [
                ['tanggal' => '15/08/2024', 'tb' => 29, 'hiv' => 1, 'dm' => 0, 'pop' => 110],
                ['tanggal' => '16/08/2024', 'tb' => 19, 'hiv' => 0, 'dm' => 1, 'pop' => 110],
                ['tanggal' => '18/08/2024', 'tb' => 1,  'hiv' => 0, 'dm' => 1, 'pop' => 110],
                ['tanggal' => '19/08/2024', 'tb' => 39, 'hiv' => 1, 'dm' => 10, 'pop' => 110],
                ['tanggal' => '20/08/2024', 'tb' => 121,'hiv' => 0, 'dm' => 5, 'pop' => 110],
                ['tanggal' => '21/08/2024', 'tb' => 94, 'hiv' => 68,'dm' => 1, 'pop' => 110],
            ],
            'metrics_comparison' => [
                ['model' => 'ARIMA (3,1,1) Tunggal', 'pendekatan' => 'Univariate Linear', 'mae' => 11.723, 'mse' => 137.428, 'rmse' => 11.723, 'mape' => 12.21],
                ['model' => 'Hybrid ARIMA-LSTM', 'pendekatan' => 'Univariate (Residual Only)', 'mae' => 3.410, 'mse' => 16.820, 'rmse' => 4.101, 'mape' => 3.85],
                ['model' => 'Hybrid ARIMA-GRU', 'pendekatan' => 'Univariate (Residual Only)', 'mae' => 3.120, 'mse' => 14.210, 'rmse' => 3.769, 'mape' => 3.52],
                ['model' => 'Hybrid ARIMA-LSTM', 'pendekatan' => 'Multivariate (HIV, DM, Pop)', 'mae' => 0.673, 'mse' => 0.453, 'rmse' => 0.673, 'mape' => 0.70],
                ['model' => 'Hybrid ARIMA-GRU', 'pendekatan' => 'Multivariate (HIV, DM, Pop)', 'mae' => 0.047, 'mse' => 0.0022, 'rmse' => 0.047, 'mape' => 0.05],
            ],
            'chart_series' => [
                'labels' => ['15 Agu', '16 Agu', '17 Agu', '18 Agu', '19 Agu', '20 Agu', '21 Agu', '22 Agu'],
                'aktual' => [29, 19, 12, 1, 39, 121, 94, 96],
                'arima' => [26.1, 22.4, 15.0, 5.8, 35.5, 115.2, 98.6, 84.28],
                'hybrid_lstm' => [28.5, 19.8, 12.6, 2.1, 38.2, 119.8, 94.9, 95.33],
                'hybrid_gru' => [28.9, 19.2, 12.1, 1.3, 38.9, 120.7, 94.2, 96.05],
                'hiv' => [1, 0, 0, 0, 1, 0, 68, 12],
                'dm' => [0, 1, 0, 1, 10, 5, 1, 8],
            ],
            'loss_history' => [
                'epochs' => [1, 5, 10, 15, 20, 25, 30],
                'lstm_train' => [0.18, 0.09, 0.05, 0.032, 0.025, 0.021, 0.019],
                'lstm_val' => [0.19, 0.10, 0.06, 0.038, 0.031, 0.029, 0.028],
                'gru_train' => [0.16, 0.075, 0.041, 0.024, 0.018, 0.015, 0.014],
                'gru_val' => [0.17, 0.082, 0.048, 0.029, 0.022, 0.020, 0.019],
            ],
            'decomposition_sample' => [
                'tanggal' => '22 Agustus 2024 (Sampel Titik Ekstrem)',
                'aktual' => 96,
                'linear_arima' => 84.277,
                'residual_et' => 11.723,
                'koreksi_lstm' => 11.050,
                'hasil_hybrid_lstm' => 95.327,
                'koreksi_gru' => 11.770,
                'hasil_hybrid_gru' => 96.047,
            ],
        ];
    }
}