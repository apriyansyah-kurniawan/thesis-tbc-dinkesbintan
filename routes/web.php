<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForecastingController;

Route::get('/', [ForecastingController::class, 'overview'])->name('overview');
Route::get('/dataset', [ForecastingController::class, 'dataset'])->name('dataset');
Route::get('/evaluasi', [ForecastingController::class, 'evaluasi'])->name('evaluasi');
Route::post('/predict-csv', [ForecastingController::class, 'predictCsv'])->name('predict.csv');