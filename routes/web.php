<?php

use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\AttendanceSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Api\SesiController;
use App\Http\Controllers\Ortu\DashboardController as OrtuDashboardController;
use App\Http\Controllers\Ortu\RiwayatController as OrtuRiwayatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\JadwalController;
use App\Http\Controllers\Siswa\RiwayatController as SiswaRiwayatController;
use App\Http\Controllers\Siswa\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->getDashboardRoute());
    }

    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->getDashboardRoute());
})->middleware(['auth', 'verified'])->name('dashboard');

// === QR scan (any authenticated user sees the page; the record POST is for siswa) ===
Route::middleware('auth')->group(function () {
    Route::get('/scan/{token}', [ScanController::class, 'showToken'])->name('scan.show');
});

Route::post('/scan', [ScanController::class, 'record'])
    ->middleware(['auth', 'role:siswa', 'throttle:5,1'])
    ->name('scan.record');

// === Admin / Guru ===
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('kelas', KelasController::class)->names('kelas');
    Route::resource('siswa', AdminSiswaController::class)->names('siswa');
    Route::resource('mapel', MataPelajaranController::class)->names('mapel');

    Route::get('/sesi', [AttendanceSessionController::class, 'index'])->name('sesi.index');
    Route::get('/sesi/create', [AttendanceSessionController::class, 'create'])->name('sesi.create');
    Route::post('/sesi', [AttendanceSessionController::class, 'store'])->name('sesi.store');
    Route::get('/sesi/{session}', [AttendanceSessionController::class, 'show'])->name('sesi.show');
    Route::post('/sesi/{session}/close', [AttendanceSessionController::class, 'close'])->name('sesi.close');
    Route::delete('/sesi/{session}', [AttendanceSessionController::class, 'destroy'])->name('sesi.destroy');

    Route::get('/sesi/{session}/status', [SesiController::class, 'status'])
        ->whereNumber('session')
        ->name('sesi.status');

    Route::get('/laporan', [AttendanceReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/sesi/{session}', [AttendanceReportController::class, 'sessionReport'])->name('laporan.session');
    Route::get('/laporan/export-pdf', [AttendanceReportController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/export-csv', [AttendanceReportController::class, 'exportCsv'])->name('laporan.export-csv');
});

// === Siswa ===
Route::middleware(['auth', 'verified', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan', [ScanController::class, 'show'])->name('scan');
    Route::get('/riwayat', [SiswaRiwayatController::class, 'index'])->name('riwayat');
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
});

// === Orang Tua ===
Route::middleware(['auth', 'verified', 'role:orang_tua'])->prefix('ortu')->name('ortu.')->group(function () {
    Route::get('/dashboard', [OrtuDashboardController::class, 'index'])->name('dashboard');
    Route::get('/riwayat', [OrtuRiwayatController::class, 'index'])->name('riwayat');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
