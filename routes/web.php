<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout.desa');
});

Route::get('/login', [LoginController::class, 'index'])->name('backend.login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('backend.logout');

#routes landing page desa
Route::get('/', [DashboardController::class, 'index'])->name('layout.desa');
Route::get('/visimisi', [DashboardController::class, 'visimisi'])->name('layout.visimisi');
Route::get('/berita1', [DashboardController::class, 'berita1'])->name('layout.DetailBerita1');
#end routes landing page desa

#routes admin desa
Route::get('/dashboardAdmin', [DashboardController::class, 'indexDesa'])->name('backend.dashboard');

#Controller Berita
Route::get('/beritaAdmin', [DashboardController::class, 'indexBerita'])->name('backend.admin.beritaDesa.index');
Route::get('/tambahBerita', [DashboardController::class, 'tambahBerita'])->name('backend.admin.beritaDesa.tambah');
#End Controller Berita

#Controller Tentang Desa
Route::get('/tentangDesa', [DashboardController::class, 'indexTentang'])->name('backend.admin.tentangDesa.index');
Route::get('/tambahtentangDesa', [DashboardController::class, 'tambahTentang'])->name('backend.admin.tentangDesa.tambah');
Route::get('/edittentangDesa', [DashboardController::class, 'updateTentang'])->name('backend.admin.tentangDesa.edit');
#End Controller Tentang Desa

#Controller Informasi Desa
Route::get('/informasiDesa', [DashboardController::class, 'indexInformasi'])->name('backend.admin.informasiDesa.index');
Route::get('/tambahinformasiDesa', [DashboardController::class, 'tambahInformasi'])->name('backend.admin.informasiDesa.tambah');
Route::get('/editinformasiDesa', [DashboardController::class, 'updateInformasi'])->name('backend.admin.informasiDesa.edit');
#End Controller Informasi Desa

#Controller Informasi Desa
Route::get('/aparaturDesa', [DashboardController::class, 'indexAparatur'])->name('backend.admin.aparaturDesa.index');
Route::get('/tambahaparaturDesa', [DashboardController::class, 'tambahAparatur'])->name('backend.admin.aparaturDesa.tambah');
Route::get('/editaparaturDesa', [DashboardController::class, 'updateAparatur'])->name('backend.admin.aparaturDesa.edit');
#End Controller Informasi Desa

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'indexDesa'])->name('backend.dashboard');
});
#routes admin desa