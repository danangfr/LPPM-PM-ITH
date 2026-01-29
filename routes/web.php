<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\AgendaController;
use App\Http\Controllers\User\BeritaController;
use App\Http\Controllers\User\DokumenController;
use App\Http\Controllers\User\PenelitianController;
use App\Http\Controllers\User\PengabdianController;
use App\Http\Controllers\User\PengumumanController;
use App\Http\Controllers\User\BidangFokusController;
use App\Http\Controllers\User\KelembagaanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ReviewerController;
use App\Http\Controllers\AuditorController;
use App\Http\Controllers\KaprodiController;
use App\Http\Controllers\Admin\TimelineController;
use App\Http\Controllers\AccountController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/foo', function () {
    Artisan::call('storage:link');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('bidang-fokus/{slug}', [BidangFokusController::class, 'show'])->name('bidang-fokus.show');
Route::get('layanan-agenda', [AgendaController::class, 'index'])->name('layanan-agenda.index');
Route::get('layanan-agenda/{slug}', [AgendaController::class, 'show'])->name('layanan-agenda.show');
Route::get('layanan-berita', [BeritaController::class, 'index'])->name('layanan-berita.index');
Route::get('layanan-berita/{slug}', [BeritaController::class, 'show'])->name('layanan-berita.show');
Route::get('layanan-pengumuman', [PengumumanController::class, 'index'])->name('layanan-pengumuman.index');
Route::get('layanan-pengumuman/{slug}', [PengumumanController::class, 'show'])->name('layanan-pengumuman.show');

Route::get('dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
Route::get('dokumen/{slug}', [DokumenController::class, 'show'])->name('dokumen.show');

Route::get('penelitian', [PenelitianController::class, 'index'])->name('penelitian.index');
Route::get('pengabdian', [PengabdianController::class, 'index'])->name('pengabdian.index');

Route::get('/kelembagaan/tentang', [KelembagaanController::class, 'tentang'])->name('kelembagaan_tentang');
Route::get('/kelembagaan/struktur_organisasi', [KelembagaanController::class, 'struktur_organisasi'])->name('kelembagaan_struktur_organisasi');
Route::get('/kelembagaan/visi_misi', [KelembagaanController::class, 'visi_misi'])->name('kelembagaan_visi_misi');

Route::view('/lppm', 'lppm.index')->name('lppm');
Route::view('/lppm/penelitian', 'lppm.penelitian')->name('lppm_penelitian');
Route::view('/lppm/pengabdian', 'lppm.pengabdian')->name('lppm_pengabdian');
Route::view('/lppm/kkn', 'lppm.kkn')->name('lppm_kkn');
Route::view('/lppm/publikasi', 'lppm.publikasi')->name('lppm_publikasi');

Route::view('/lpmu', 'lpmu.index')->name('lpmu');

Route::view('/pengumuman', 'pengumuman')->name('pengumuman');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
Route::prefix('admin')->group(function () {
    // Route::resource('timeline', TimelineController::class); // Removed duplicate
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('timeline', TimelineController::class); // Removed except(['show']) to start fresh, or keep it if show is not needed. The controller doesn't have show method, so except show is fine.
    Route::resource('landing-page', \App\Http\Controllers\Admin\LandingPageController::class)->only(['index', 'update']);
    Route::resource('landing-page', \App\Http\Controllers\Admin\LandingPageController::class)->only(['index', 'update']);
    Route::resource('laporan-kemajuan', \App\Http\Controllers\Admin\PPM\LaporanKemajuanController::class)->only(['index', 'show']);
    Route::get('laporan-kemajuan/{id}/download-pdf', [\App\Http\Controllers\Admin\PPM\LaporanKemajuanController::class, 'downloadPdf'])->name('laporan-kemajuan.download-pdf');
});


Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/dashboard', [DosenController::class, 'dashboard'])->name('dosen.dashboard');
});

Route::middleware(['auth', 'role:reviewer'])->group(function () {
    Route::get('/reviewer/dashboard', [ReviewerController::class, 'dashboard'])->name('reviewer.dashboard');
});

Route::middleware(['auth', 'role:auditor'])->group(function () {
    Route::get('/auditor/dashboard', [AuditorController::class, 'dashboard'])->name('auditor.dashboard');
});

Route::middleware(['auth', 'role:kaprodi'])->group(function () {
    Route::get('/kaprodi/dashboard', [KaprodiController::class, 'dashboard'])->name('kaprodi.dashboard');
});

require __DIR__ . '/auth.php';

// Account routes (shared by all authenticated roles)
Route::middleware(['auth'])->group(function () {
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::get('/account/settings', [AccountController::class, 'settings'])->name('account.settings');
    Route::get('/account/activity', [AccountController::class, 'activity'])->name('account.activity');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
});




/*
|
| Admin Routes
|
*/

Route::get('/debug-rab-data', function() {
    return [
        'kelompok_rab_columns' => \Illuminate\Support\Facades\Schema::getColumnListing('kelompok_rab'),
        'kelompok_rab_data' => \App\Models\KelompokRab::all(),
        'komponen_rab_columns' => \Illuminate\Support\Facades\Schema::getColumnListing('komponen_rab'),
        'komponen_rab_data' => \App\Models\KomponenRab::all(),
    ];
});
