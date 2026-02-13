<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OCRController;

Route::get('/', [OCRController::class, 'index']);
Route::post('/scan', [OCRController::class, 'scan'])->name('ocr.scan');
