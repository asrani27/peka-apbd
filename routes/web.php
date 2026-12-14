<?php

use App\Http\Controllers\AdminCapaianController;
use App\Models\Deviasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IkpaController;
use App\Http\Controllers\SkpdController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RevisiController;
use App\Http\Controllers\DeviasiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PenyerapanController;
use App\Http\Controllers\AdminDeviasiController;
use App\Http\Controllers\AdminPenyerapanController;
use App\Http\Controllers\AdminRevisiController;
use App\Http\Controllers\CapaianController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LaporanController;

Route::get('/', [LoginController::class, 'welcome']);
Route::get('/welcome1', function () {
    return view('welcome1');
});
Route::get('/welcome2', function () {
    return view('welcome2');
});
Route::get('/welcome3', function () {
    return view('welcome3');
});
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'admin']);

    Route::get('/admin/ikpa/deviasi', [AdminDeviasiController::class, 'index']);
    Route::get('/admin/ikpa/deviasi/add', [AdminDeviasiController::class, 'add']);
    Route::post('/admin/ikpa/deviasi/add', [AdminDeviasiController::class, 'store']);
    Route::get('/admin/ikpa/deviasi/edit/{id}', [AdminDeviasiController::class, 'edit']);
    Route::post('/admin/ikpa/deviasi/edit/{id}', [AdminDeviasiController::class, 'update']);
    Route::get('/admin/ikpa/deviasi/delete/{id}', [AdminDeviasiController::class, 'delete']);

    Route::get('/admin/ikpa/penyerapan', [AdminPenyerapanController::class, 'index']);

    Route::get('/admin/ikpa/revisi', [AdminRevisiController::class, 'index']);
    Route::get('/admin/ikpa/revisi/{id}', [AdminRevisiController::class, 'detail']);
    Route::post('/admin/ikpa/revisi/keberatan/{id}', [AdminRevisiController::class, 'storeKeberatan']);
    Route::get('/admin/ikpa/revisi/keberatan/delete/{id}', [AdminRevisiController::class, 'deleteKeberatan']);

    Route::get('/admin/ikpa/capaian', [AdminCapaianController::class, 'index']);
    Route::get('/admin/ikpa/capaian/add', [AdminCapaianController::class, 'add']);
    Route::post('/admin/ikpa/capaian/add', [AdminCapaianController::class, 'store']);
    Route::get('/admin/ikpa/capaian/edit/{id}', [AdminCapaianController::class, 'edit']);
    Route::post('/admin/ikpa/capaian/edit/{id}', [AdminCapaianController::class, 'update']);
    Route::get('/admin/ikpa/capaian/delete/{id}', [AdminCapaianController::class, 'delete']);
    Route::get('/admin/ikpa/capaian/detail/{id}', [AdminCapaianController::class, 'detail']);
    Route::post('/admin/ikpa/capaian/insert-all-skpd', [AdminCapaianController::class, 'insertAllSkpd']);
    Route::delete('/admin/ikpa/capaian/delete-all-skpd', [AdminCapaianController::class, 'deleteAllSkpd']);
});
Route::middleware(['auth', 'superadmin'])->group(function () {
    Route::get('/superadmin', [HomeController::class, 'superadmin']);
    Route::post('/superadmin', [HomeController::class, 'superadmin']);
    Route::get('/superadmin/home/export-pdf', [HomeController::class, 'exportChartToPDF'])->name('home.export-pdf');
    Route::get('/superadmin/penilaian/hasil', [PenilaianController::class, 'index']);
    Route::get('/superadmin/penilaian', [PenilaianController::class, 'index']);
    Route::get('/superadmin/penilaian/export-pdf', [PenilaianController::class, 'exportPDF'])->name('penilaian.export-pdf');
    Route::get('/superadmin/skpd', [SkpdController::class, 'index']);
    Route::get('/superadmin/skpd/createuser/{id}', [SkpdController::class, 'createuser']);
    Route::get('/superadmin/skpd/resetpass/{id}', [SkpdController::class, 'resetpass']);
    Route::get('/superadmin/skpd/edit/{id}', [SkpdController::class, 'edit']);
    Route::put('/superadmin/skpd/update/{id}', [SkpdController::class, 'update']);
    Route::get('/superadmin/ikpa', [IkpaController::class, 'index']);
    Route::get('/superadmin/ikpa/add', [IkpaController::class, 'create']);
    Route::post('/superadmin/ikpa/add', [IkpaController::class, 'store']);
    Route::get('/superadmin/ikpa/edit/{id}', [IkpaController::class, 'edit']);
    Route::post('/superadmin/ikpa/edit/{id}', [IkpaController::class, 'update']);
    // Route::get('/superadmin/ikpa/delete/{id}', [IkpaController::class, 'delete']);

    Route::get('/superadmin/ikpa/revisi', [RevisiController::class, 'index']);
    Route::post('/superadmin/ikpa/revisi/insert-all-skpd', [RevisiController::class, 'insertAllSkpd']);
    Route::delete('/superadmin/ikpa/revisi/delete-all-skpd', [RevisiController::class, 'deleteAllSkpd']);
    Route::get('/superadmin/ikpa/revisi/{id}', [RevisiController::class, 'detail']);
    Route::post('/superadmin/ikpa/revisi/{id}/import', [RevisiController::class, 'import']);
    Route::get('/superadmin/ikpa/revisi/detail/{id}/edit', [RevisiController::class, 'editDetail']);
    Route::put('/superadmin/ikpa/revisi/detail/{id}/update', [RevisiController::class, 'updateDetail']);
    Route::delete('/superadmin/ikpa/revisi/detail/{id}/delete', [RevisiController::class, 'deleteDetail']);
    Route::post('/superadmin/ikpa/revisi/{id}', [RevisiController::class, 'store']);
    Route::get('/superadmin/ikpa/revisi/{id}/edit/{revisi_id}', [RevisiController::class, 'edit']);
    Route::post('/superadmin/ikpa/revisi/{id}/edit/{revisi_id}', [RevisiController::class, 'update']);
    Route::get('/superadmin/ikpa/revisi/{id}/delete', [RevisiController::class, 'delete']);

    Route::get('/superadmin/ikpa/deviasi', [DeviasiController::class, 'index']);
    Route::get('/superadmin/ikpa/deviasi/add', [DeviasiController::class, 'add']);
    Route::post('/superadmin/ikpa/deviasi/add', [DeviasiController::class, 'store']);
    Route::get('/superadmin/ikpa/deviasi/insert-all-skpd', [DeviasiController::class, 'insertAllSkpd']);
    Route::get('/superadmin/ikpa/deviasi/insert-all-2025', [DeviasiController::class, 'insertAllSkpd']);
    Route::get('/superadmin/ikpa/deviasi/edit/{id}', [DeviasiController::class, 'edit']);
    Route::get('/superadmin/ikpa/deviasi/detail/{id}', [DeviasiController::class, 'detail']);
    Route::get('/superadmin/ikpa/deviasi/detail/{id}/export-excel', [DeviasiController::class, 'exportExcel']);
    Route::post('/superadmin/ikpa/deviasi/edit/{id}', [DeviasiController::class, 'update']);
    Route::get('/superadmin/ikpa/deviasi/delete/{id}', [DeviasiController::class, 'delete']);
    Route::get('/superadmin/ikpa/deviasi/detail/{kode_skpd}/{tahun}/tarikdata', [DeviasiController::class, 'tarikdata']);
    Route::get('/superadmin/ikpa/penyerapan', [PenyerapanController::class, 'index']);
    Route::get('/superadmin/ikpa/penyerapan/detail/{id}', [PenyerapanController::class, 'detail']);
    Route::get('/superadmin/ikpa/penyerapan/detail/{id}/export-excel', [PenyerapanController::class, 'exportExcel']);


    Route::get('/superadmin/ikpa/capaian', [CapaianController::class, 'index']);
    Route::get('/superadmin/ikpa/capaian/add', [CapaianController::class, 'add']);
    Route::post('/superadmin/ikpa/capaian/add', [CapaianController::class, 'store']);
    Route::get('/superadmin/ikpa/capaian/edit/{id}', [CapaianController::class, 'edit'])->name('capaian.edit');
    Route::get('/superadmin/ikpa/capaian/detail/{id}', [CapaianController::class, 'detail'])->name('capaian.detail');
    Route::post('/superadmin/ikpa/capaian/detail/{id}/import', [CapaianController::class, 'importDetail']);
    Route::post('/superadmin/ikpa/capaian/edit/{id}', [CapaianController::class, 'update'])->name('capaian.update');
    Route::get('/superadmin/ikpa/capaian/delete/{id}', [CapaianController::class, 'delete']);
    Route::post('/superadmin/ikpa/capaian/insert-all-skpd', [CapaianController::class, 'insertAllSkpd']);
    Route::delete('/superadmin/ikpa/capaian/delete-all-skpd', [CapaianController::class, 'deleteAllSkpd']);

    Route::get('/superadmin/penilaian/jadwal', [JadwalController::class, 'index']);
    Route::get('/superadmin/penilaian/jadwal/create', [JadwalController::class, 'create']);
    Route::post('/superadmin/penilaian/jadwal/create', [JadwalController::class, 'store']);
    Route::get('/superadmin/penilaian/jadwal/edit/{id}', [JadwalController::class, 'edit']);
    Route::post('/superadmin/penilaian/jadwal/edit/{id}', [JadwalController::class, 'update']);
    Route::get('/superadmin/penilaian/jadwal/delete/{id}', [JadwalController::class, 'destroy']);

    Route::get('/superadmin/laporan', [LaporanController::class, 'index']);
    Route::post('/superadmin/laporan', [LaporanController::class, 'index']);
    Route::get('/superadmin/laporan/export', [LaporanController::class, 'exportExcel'])->name('superadmin.laporan.export');

    Route::get(
        '/superadmin/ikpa/penyerapan/{id}',
        function () {
            Session::flash('warning', 'Aplikasi Kenangan sedang pengembangan');
            return back();
        }
    );
    Route::get(
        '/superadmin/ikpa/capaian/{id}',
        function () {
            Session::flash('warning', 'Aplikasi Kenangan sedang pengembangan');
            return back();
        }
    );
});
Route::get('/logout', function () {
    Auth::logout();
    Session::flash('success', 'Anda Telah Logout');
    return redirect('/');
});
