<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'petugas') {
        return redirect()->route('petugas.dashboard');
    }

    return redirect()->route('pelapor.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:pelapor'])
    ->group(function () {
        Route::get('/laporan-saya', [
            ReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/buat-laporan', [
            ReportController::class,
            'create'
        ])->name('reports.create');

        Route::post('/buat-laporan', [
            ReportController::class,
            'store'
        ])->name('reports.store');
    });

    Route::middleware(['auth', 'role:petugas'])
    ->group(function () {
        Route::get('/petugas/laporan', [
            ReportController::class,
            'staffIndex'
        ])->name('petugas.reports');

        Route::patch('/petugas/laporan/{report}', [
            ReportController::class,
            'updateStatus'
        ])->name('petugas.reports.update');
    });

    Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/laporan', [
            AdminController::class,
            'reports'
        ])->name('reports');

        Route::get('/pengguna', [
            AdminController::class,
            'users'
        ])->name('users');

        Route::post('/pengguna', [
            AdminController::class,
            'storeUser'
        ])->name('users.store');

        Route::patch('/pengguna/{user}/role', [
            AdminController::class,
            'updateRole'
        ])->name('users.update-role');
    });

Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', function () {
        $totalLaporan = \App\Models\Report::count();
        $laporanMenunggu = \App\Models\Report::where('status', 'menunggu')->count();
        $laporanDiproses = \App\Models\Report::where('status', 'diproses')->count();
        $laporanSelesai = \App\Models\Report::where('status', 'selesai')->count();
        $totalPengguna = \App\Models\User::count();

        return view('dashboard.admin', compact(
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai',
            'totalPengguna'
        ));
    })->name('admin.dashboard');

Route::middleware(['auth', 'role:petugas'])
    ->get('/petugas/dashboard', function () {
        $totalLaporan = \App\Models\Report::count();

        $laporanMenunggu = \App\Models\Report::where(
            'status',
            'menunggu'
        )->count();

        $laporanDiproses = \App\Models\Report::where(
            'status',
            'diproses'
        )->count();

        $laporanSelesai = \App\Models\Report::where(
            'status',
            'selesai'
        )->count();

        return view('dashboard.petugas', compact(
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai'
        ));
    })->name('petugas.dashboard');

Route::middleware(['auth', 'role:pelapor'])
    ->get('/pelapor/dashboard', function () {
        $userId = auth()->id();

        $totalLaporan = \App\Models\Report::where(
            'user_id',
            $userId
        )->count();

        $laporanMenunggu = \App\Models\Report::where(
            'user_id',
            $userId
        )->where('status', 'menunggu')->count();

        $laporanDiproses = \App\Models\Report::where(
            'user_id',
            $userId
        )->where('status', 'diproses')->count();

        $laporanSelesai = \App\Models\Report::where(
            'user_id',
            $userId
        )->where('status', 'selesai')->count();

        return view('dashboard.pelapor', compact(
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai'
        ));
    })->name('pelapor.dashboard');

require __DIR__.'/auth.php';
