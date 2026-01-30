<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageEditorController;

Route::get('/', [ImageEditorController::class, 'index'])->name('upload');
Route::post('/upload', [ImageEditorController::class, 'processUpload'])->name('image.upload');
Route::get('/editor/{filename}', [ImageEditorController::class, 'editor'])->name('editor');
Route::post('/detect-text', [ImageEditorController::class, 'detectText'])->name('detect.text');
Route::post('/download', [ImageEditorController::class, 'download'])->name('download');