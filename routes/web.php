<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\MahasiswaAjaxController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? to_route('mahasiswa-ajax.index')
    : to_route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('storage/foto-profil/{filename}', [FotoController::class, 'show'])
    ->where('filename', '[A-Za-z0-9]{40}\.(?:jpg|jpeg|png|webp)')
    ->name('foto.show');

Route::middleware('auth')->group(function () {
    // Modul 1: CRUD Mahasiswa AJAX
    Route::view('/mahasiswa-ajax', 'mahasiswa.ajax-index')->name('mahasiswa-ajax.index');
    Route::prefix('mahasiswa-ajax')->controller(MahasiswaAjaxController::class)->group(function () {
        Route::get('data', 'data')->name('mahasiswa-ajax.data');
        Route::post('/', 'store');
        Route::put('{mahasiswa}', 'update');
        Route::delete('{mahasiswa}', 'destroy');
    });

    // Modul 2: Dokumen, Lampiran, dan Foto Profil
    Route::resource('dokumen', DokumenController::class)->parameters(['dokumen' => 'dokumen']);
    Route::get('dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    Route::post('dokumen/{dokumen}/lampiran', [LampiranController::class, 'store'])->name('lampiran.store');
    Route::get('dokumen/{dokumen}/lampiran/{lampiran}/download', [LampiranController::class, 'download'])->name('lampiran.download');
    Route::delete('dokumen/{dokumen}/lampiran/{lampiran}', [LampiranController::class, 'destroy'])->name('lampiran.destroy');
    Route::get('foto-profil', [FotoController::class, 'edit'])->name('foto.edit');
    Route::patch('foto-profil', [FotoController::class, 'update'])->name('foto.update');
});
