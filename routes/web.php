<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\RespondenController;
use App\Http\Controllers\JawabanController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\HasilEvaluasiController;
use App\Http\Controllers\PeriodeEvaluasiController;
use App\Http\Controllers\PertanyaanController;
use App\Http\Controllers\KelolaAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Publik untuk Unduh PDF Laporan Karyawan
Route::get('/laporan-karyawan/{hash}', [\App\Http\Controllers\HasilEvaluasiController::class, 'downloadLaporanPublik'])->name('laporan-karyawan.download');

// Password Reset (OTP) Routes
Route::post('/password-reset/send-code', [\App\Http\Controllers\PasswordResetController::class, 'sendCode'])->name('password.send-code');
Route::post('/password-reset/verify-code', [\App\Http\Controllers\PasswordResetController::class, 'verifyCode'])->name('password.verify-code');
Route::post('/password-reset/reset', [\App\Http\Controllers\PasswordResetController::class, 'resetPassword'])->name('password.reset-submit');

// Route yang bisa diakses semua yang sudah login (Admin & User)
Route::middleware(['auth'])->group(function () {
    Route::get('/jawaban/create', [JawabanController::class, 'create'])->name('jawaban.create');
    Route::post('/jawaban', [JawabanController::class, 'store'])->name('jawaban.store');
});

// Group Routes View-Only untuk Admin, Ketua Prodi, dan Pimpinan
Route::middleware(['auth', 'role:admin,ketua_prodi,pimpinan'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Rute Laporan Hasil Evaluasi (Hanya lihat dan cetak)
    Route::get('/hasil-evaluasi', [HasilEvaluasiController::class, 'index'])->name('hasil-evaluasi.index');
    Route::get('/hasil-evaluasi/cetak', [HasilEvaluasiController::class, 'cetak'])->name('hasil-evaluasi.cetak');
    Route::get('/hasil-evaluasi/{id}/cetak-detail', [HasilEvaluasiController::class, 'cetakDetail'])->name('hasil-evaluasi.cetak-detail');
    Route::get('/hasil-evaluasi/{id}/cetak-dosen-ta', [HasilEvaluasiController::class, 'cetakDosenTA'])->name('hasil-evaluasi.cetak-dosen-ta');
    Route::get('/hasil-evaluasi/{id}/detail-karyawan', [HasilEvaluasiController::class, 'detailKaryawan'])->name('hasil-evaluasi.detail-karyawan');
    Route::get('/hasil-evaluasi/{id}/cetak-semua-tendik', [HasilEvaluasiController::class, 'cetakSemuaTendik'])->name('hasil-evaluasi.cetak-semua-tendik');
    Route::get('/hasil-evaluasi/{id}/cetak-tendik/{karyawan_id}', [HasilEvaluasiController::class, 'cetakTendik'])->name('hasil-evaluasi.cetak-tendik');
});

// Group Routes Khusus Admin (Middleware auth + role:admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    
    // CRUD Jenis Evaluasi
    Route::resource('jenis-evaluasi', App\Http\Controllers\JenisEvaluasiController::class);
    
    // CRUD Resource (Hanya bisa dikelola Admin)
    Route::resource('periode-evaluasi', PeriodeEvaluasiController::class);
    Route::patch('/periode-evaluasi/{id}/toggle-status', [PeriodeEvaluasiController::class, 'toggleStatus'])->name('periode-evaluasi.toggle-status');
    Route::get('/responden/import-mahasiswa', [RespondenController::class, 'showImportMahasiswa'])->name('responden.import-mahasiswa');
    Route::get('/responden/import-tendik', [RespondenController::class, 'showImportTendik'])->name('responden.import-tendik');
    Route::post('/responden/import', [RespondenController::class, 'import'])->name('responden.import');
    Route::delete('/responden/destroy-all', [RespondenController::class, 'destroyAll'])->name('responden.destroy-all');
    Route::resource('responden', RespondenController::class);
    Route::patch('/responden/{id}/status', [RespondenController::class, 'updateStatus'])->name('responden.update-status');
    Route::resource('kuesioner', KuesionerController::class);
    // Kuesioner: Hapus Semua & Hapus Terpilih
    Route::delete('/kuesioner-destroy-all', [KuesionerController::class, 'destroyAll'])->name('kuesioner.destroy-all');
    Route::delete('/kuesioner-destroy-selected', [KuesionerController::class, 'destroySelected'])->name('kuesioner.destroy-selected');
    // Kuesioner: Import dari Excel & Export Laporan
    Route::get('/kuesioner/template-import', [KuesionerController::class, 'downloadTemplate'])->name('kuesioner.template');
    Route::post('/kuesioner/import-excel', [KuesionerController::class, 'importExcel'])->name('kuesioner.import');
    Route::get('/kuesioner/{kuesioner}/export-laporan', [KuesionerController::class, 'exportLaporan'])->name('kuesioner.export');
    
    // Route Kelola Pertanyaan
    Route::get('/kuesioner/{kuesioner_id}/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan.index');
    Route::post('/kuesioner/{kuesioner_id}/pertanyaan', [PertanyaanController::class, 'store'])->name('pertanyaan.store');
    Route::get('/pertanyaan/{id}/edit', [PertanyaanController::class, 'edit'])->name('pertanyaan.edit');
    Route::put('/pertanyaan/{id}', [PertanyaanController::class, 'update'])->name('pertanyaan.update');
    Route::delete('/pertanyaan/{id}', [PertanyaanController::class, 'destroy'])->name('pertanyaan.destroy');

    Route::delete('/jawaban/destroy-all', [JawabanController::class, 'destroyAll'])->name('jawaban.destroy-all');
    Route::delete('/jawaban/kuesioner/{kuesionerId}', [JawabanController::class, 'destroyByKuesioner'])->name('jawaban.destroy-by-kuesioner');
    Route::resource('jawaban', JawabanController::class)->except(['create', 'store']);
    Route::get('/hasil-evaluasi/{id}/preview-kirim/{karyawan_id}', [HasilEvaluasiController::class, 'previewKirim'])->name('hasil-evaluasi.preview-kirim');
    Route::post('/hasil-evaluasi/{id}/update-kontak/{karyawan_id}', [HasilEvaluasiController::class, 'updateKontakKirim'])->name('hasil-evaluasi.update-kontak');
    Route::post('/hasil-evaluasi/{id}/kirim-email/{karyawan_id}', [HasilEvaluasiController::class, 'kirimEmailLangsung'])->name('hasil-evaluasi.kirim-email-langsung');

    Route::resource('hasil-evaluasi', HasilEvaluasiController::class)->except(['index', 'edit', 'update', 'show']);

    // Analisis Routes
    Route::get('/analisis', function () {
        return view('analisis.index');
    });
    Route::get('/analisis/likert-ta', [AnalisisController::class, 'likertTA'])->name('analisis.likert-ta');
    Route::get('/analisis/likert-umum', [AnalisisController::class, 'likertUmum'])->name('analisis.likert-umum');
    Route::get('/analisis/csi-pmb', [AnalisisController::class, 'csiPMB'])->name('analisis.csi-pmb');
    Route::get('/analisis/saw-karyawan', [AnalisisController::class, 'sawKaryawan'])->name('analisis.saw-karyawan');
});

// Group Routes Khusus Superadmin (Middleware auth + role:superadmin)
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin/kelola-admin/create', [KelolaAdminController::class, 'create'])->name('kelola-admin.create');
    Route::get('/superadmin/kelola-admin', [KelolaAdminController::class, 'index'])->name('kelola-admin.index');
    Route::post('/superadmin/kelola-admin', [KelolaAdminController::class, 'store'])->name('kelola-admin.store');
    Route::get('/superadmin/kelola-admin/{id}/edit', [KelolaAdminController::class, 'edit'])->name('kelola-admin.edit');
    Route::put('/superadmin/kelola-admin/{id}', [KelolaAdminController::class, 'update'])->name('kelola-admin.update');
    Route::delete('/superadmin/kelola-admin/{id}', [KelolaAdminController::class, 'destroy'])->name('kelola-admin.destroy');
    Route::patch('/superadmin/kelola-admin/{id}/approve', [KelolaAdminController::class, 'approve'])->name('kelola-admin.approve');
    Route::patch('/superadmin/kelola-admin/{id}/reject', [KelolaAdminController::class, 'reject'])->name('kelola-admin.reject');
    Route::patch('/superadmin/kelola-admin/{id}/make-superadmin', [KelolaAdminController::class, 'makeSuperadmin'])->name('kelola-admin.make-superadmin');
});

// Group Routes Khusus User (Middleware auth + role:user)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/kuesioner', [UserDashboardController::class, 'kuesionerList'])->name('user.kuesioner');
    Route::get('/user/kuesioner/{id}/isi', [UserDashboardController::class, 'isiKuesioner'])->name('user.kuesioner.isi');
    Route::post('/user/kuesioner/{id}/submit', [UserDashboardController::class, 'submitKuesioner'])->name('user.kuesioner.submit');
});
