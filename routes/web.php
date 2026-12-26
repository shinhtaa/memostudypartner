<?php

use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SoalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KuisBabController;
use App\Http\Controllers\MemoController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\XpLevelController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/modul', [ModulController::class, 'index'])->name('modul');
    Route::get('/modul/{id}', [ModulController::class, 'show'])
        ->whereNumber('id')
        ->name('modul.detail');

    Route::get('/modul/{id}/kuis', [KuisBabController::class, 'show'])
        ->whereNumber('id')
        ->name('modul.kuis');
    Route::post('/modul/{id}/kuis', [KuisBabController::class, 'submit'])
        ->whereNumber('id')
        ->name('modul.kuis.submit');

    Route::get('/memo', [MemoController::class, 'index'])->name('memo.index');
    Route::post('/memo/kirim', [MemoController::class, 'kirim'])->name('memo.kirim');
    Route::post('/memo/end-chat', [MemoController::class, 'endChat'])->name('memo.end-chat');
    Route::get('/progress-memo', [MemoController::class, 'progress'])->name('memo.progress');

    Route::get('/progress', [XpLevelController::class, 'xp'])->name('progress');
    Route::get('/level', [XpLevelController::class, 'level'])->name('level');
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('home');
        })->name('dashboard');

        Route::resource('materi', MateriController::class);
        Route::resource('soal', SoalController::class);

        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('siswa.destroy');
    });
});