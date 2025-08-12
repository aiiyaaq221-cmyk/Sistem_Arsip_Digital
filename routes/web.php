<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\KaryawanAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\ArsipBackupController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PermintaanAksesController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login'); // Tambahkan route untuk halaman utama
})->name('home');

//LOGOUT
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth')->name('logout');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware('admin')->group(function () {
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/admin/edit', [ArsipController::class, 'edit'])->name('admin.edit');
        // Route::get('/admin/logs', [ArsipController::class, 'logs'])->name('admin.logs');
        Route::resource('admin', ArsipController::class)->only(['index', 'create', 'store']);
        Route::get('/admin/{id}/preview', [ArsipController::class, 'preview'])->name('admin.preview');
        Route::get('/admin/{id}/download', [ArsipController::class, 'download'])->name('admin.download');
        Route::get('/admin/{id}/edit', [ArsipController::class, 'edit'])->name('admin.edit');
        Route::put('/admin/{id}', [ArsipController::class, 'update'])->name('admin.update');
        Route::get('/admin/logs', [karyawanController::class, 'logs'])->name('admin.logs');;

        // Route::patch('/admin/karyawan/{id}/toggle-aktif', [ArsipController::class, 'toggleAktif'])->name('admin.toggleAktif');

        //backup arsip & file 
        Route::get('/arsip/backup/download', [ArsipBackupController::class, 'downloadBackup'])->name('arsip.backup.download');
       
        //permintaan akses
        Route::get('/admin/permintaan-akses', [PermintaanAksesController::class, 'index'])->name('permintaan.index');
        Route::post('/admin/permintaan-akses/{id}/{status}', [PermintaanAksesController::class, 'updateStatus'])->name('permintaan.status');
        Route::post('/admin/permintaan/update-status', [PermintaanAksesController::class, 'updateStatus'])->name('permintaan.updateStatus');


        //kelola karyawan dan admin
        Route::post('/admin/kelola_karyawan', [AdminController::class, 'store'])->name('admin.kelola_karyawan.store');
        Route::get('/admin/kelola_karyawan', [AdminController::class, 'create'])->name('admin.kelola_karyawan');
        Route::put('/karyawan/kelola-karyawan/{id}', [AdminController::class, 'update'])->name('admin.kelola_karyawan.update');
        Route::delete('/karyawan/kelola-karyawan/{id}', [AdminController::class, 'destroy'])->name('admin.kelola_karyawan.destroy');


        //admin kategori
        Route::get('/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
        Route::get('/admin/kategori_tambah', [KategoriController::class, 'create'])->name('admin.kategori_tambah');
        Route::post('/admin/kategori_simpan', [KategoriController::class, 'store'])->name('admin.kategori_simpan');
        Route::get('/admin/{kategori_edit}/edit', [KategoriController::class, 'edit'])->name('admin.kategori_edit');
        Route::put('/admin/{kategori}', [KategoriController::class, 'update'])->name('admin.update');
        Route::delete('admin/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('admin.kategori_hapus');
        Route::put('admin/kategori/{kategori_update}', [KategoriController::class, 'update'])->name('admin.kategori_update');
        Route::get('admin/kategori/{kategori_edit}/edit', [KategoriController::class, 'edit'])->name('admin.kategori_edit');

    });



    //karyawan
    Route::middleware('karyawan')->group(function () {
        //LOGIN KARYAWAN
            Route::get('karyawan/index', [KaryawanController::class, 'index'])->name('karyawan.index');
            Route::post('/karyawan/index', [KaryawanController::class, 'upload'])->name('karyawan.upload');
            Route::put('/karyawan/index/update', [KaryawanController::class, 'update'])->name('karyawan.profile.update');
            Route::get('/karyawan/arsip/preview/{id}', [KaryawanController::class, 'preview'])->name('karyawan.preview');
            Route::get('/karyawan/arsip/download/{id}', [KaryawanController::class, 'download'])->name('karyawan.download');
            Route::post('karyawan/notifikasi/mark-as-read', [KaryawanController::class, 'markNotif'])->name('notifikasi.markAsRead');
            Route::post('karyawan/notifikasi/kirim/{arsip_id}', [KaryawanController::class, 'kirimNotifikasi']);

            Route::post('/permintaan-akses/{arsipId}', [PermintaanAksesController::class, 'kirimPermintaan'])->name('permintaan.kirim');
            
            Route::get('/cek-status-permintaan', [KaryawanController::class, 'cekStatus'])
                ->name('karyawan.cekStatus');

    });



    
});

require __DIR__.'/auth.php';
