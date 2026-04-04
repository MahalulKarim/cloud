<?php

use App\Http\Controllers\ClipboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// --- AKSES PUBLIK (Tanpa Login) ---
Route::get('/s/{token}', [ShareController::class, 'show'])->name('share.show');

// --- AKSES PRIVATE (Harus Login) ---
Route::middleware(['auth'])->group(function () {
    // Route untuk mengaktifkan/mematikan fitur share
    Route::post('/share/toggle/{id}/{type}', [ShareController::class, 'toggle'])->name('share.toggle');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::post('/folders', [FolderController::class, 'store'])->name('folders.store');
    Route::put('/folders/{folder}', [FolderController::class, 'update'])->name('folders.update');
    Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
    Route::put('/files/{file}', [FileController::class, 'update'])->name('files.update');
    Route::delete('/files/{file}', [FileController::class, 'destroy'])->name('files.destroy');
    // Rute untuk membuka halaman editor (GET)
    Route::get('/files/{file}/edit-content', [FileController::class, 'editContent'])->name('files.editContent');

    // Rute untuk menyimpan hasil edit dari editor ke file docx (POST/PUT)
    Route::put('/files/{file}/update-content', [FileController::class, 'updateContent'])->name('files.updateContent');

    Route::delete('/multi-delete', [FileController::class, 'multiDelete'])->name('files.multiDelete');
});

Route::prefix('trash')->group(function () {
    Route::get('/', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/restore/{id}/{type}', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/force-delete/{id}/{type}', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');
    
    // Untuk Multi-Action
    Route::post('/multi-restore', [TrashController::class, 'multiRestore'])->name('trash.multiRestore');
    Route::delete('/multi-force-delete', [TrashController::class, 'multiForceDelete'])->name('trash.multiForceDelete');

    Route::delete('/trash/clear-all', [TrashController::class, 'clearAll'])->name('trash.clearAll');
});

Route::post('/clipboard/copy', [ClipboardController::class, 'copy'])->name('clipboard.copy');
Route::post('/clipboard/cut', [ClipboardController::class, 'cut'])->name('clipboard.cut');
Route::post('/clipboard/paste/{target_folder_id?}', [ClipboardController::class, 'paste'])->name('clipboard.paste');
Route::post('/clipboard/clear', [ClipboardController::class, 'clear'])->name('clipboard.clear');
