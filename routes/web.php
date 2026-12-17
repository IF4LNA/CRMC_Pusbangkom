<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\CrmcController;
use App\Http\Controllers\DokumenDasarHukumController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PemulihanDokumenController;
use App\Http\Controllers\SopController;
use Illuminate\Support\Facades\Route;

// Halaman yang dibuka pertama kali saat pengunjung mengetik alamat situs.
// Beranda lebih tepat jadi pintu masuk daripada dashboard: isinya
// penjelasan CRMC, bagan struktur, galeri, dan peta.
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// "/home" ditangani sama seperti "/". Ditahankan supaya tautan lama yang
// sudah dibagikan atau disimpan di browser tidak jadi buntu.
Route::get('/home', [HomeController::class, 'index'])->name('beranda.alias');

// Dashboard utama CRMC. Daftar bidang & sub-bidang dibaca dari database
// sehingga admin bisa menambah sub-bidang tanpa mengubah kode.
Route::get('/dashboard', [BidangController::class, 'dashboard'])->name('crmc.dashboard');

// Kumpulan seluruh dokumen SOP (Komponen 3) dari semua sub-bidang
Route::get('/sop', [SopController::class, 'index'])->name('sop.index');

// Panduan singkat penggunaan aplikasi. Hanya untuk pengguna yang sudah
// masuk, karena isinya membahas menu dan hak akses internal.
Route::get('/faq', [FaqController::class, 'index'])
    ->middleware('auth')
    ->name('faq.index');

// Autentikasi Pengguna (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pemulihan kata sandi (lupa kata sandi) memakai tabel password_reset_tokens.
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:password-reset')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:password-reset')
        ->name('password.update');
});

// ========================
// ADMIN: Panel Administrator (hanya admin)
// Semua route di bawah ini dilindungi middleware 'auth' dan otorisasi admin
// ditegak ulang di dalam AdminController.
// ========================
Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Halaman utama panel admin (menu Kelola Pegawai & Kelola Dokumen).
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // --- Kelola Akun Pegawai (dipindahkan dari halaman 8 komponen / admin/pegawai lama) ---
    Route::get('/pegawai', [AdminController::class, 'pegawai'])->name('pegawai.index');
    Route::post('/pegawai', [AdminController::class, 'simpanAkun'])->name('pegawai.store');
    Route::put('/pegawai/{id}', [AdminController::class, 'updateAkun'])->name('pegawai.update');
    Route::patch('/pegawai/{id}/toggle-status', [AdminController::class, 'toggleStatusAkun'])->name('pegawai.toggle-status');
    Route::delete('/pegawai/{id}', [AdminController::class, 'hapusAkun'])->name('pegawai.delete');

    // --- Penugasan Pegawai (per tahun) ---
    Route::get('/penugasan', [AdminController::class, 'penugasan'])->name('penugasan.index');
    Route::post('/penugasan', [AdminController::class, 'simpanPenugasan'])->name('penugasan.store');
    Route::get('/pegawai/penugasan', [AdminController::class, 'penugasan'])->name('pegawai.penugasan.index');
    Route::post('/pegawai/penugasan', [AdminController::class, 'simpanPenugasan'])->name('pegawai.penugasan.store');

    // --- Pemulihan Dokumen dari Private Storage ---
    Route::get('/pemulihan-dokumen', [PemulihanDokumenController::class, 'index'])->name('pemulihan.index');
    Route::post('/pemulihan-dokumen/pulihkan', [PemulihanDokumenController::class, 'pulihkan'])->name('pemulihan.recover');

    // --- Kelola Dokumen (dipindahkan dari halaman 8 komponen) ---
    Route::get('/dokumen', [AdminController::class, 'dokumen'])->name('dokumen.index');

    // Tambah tahun tambahan (dipindahkan dari crmc.tahun.store)
    Route::post('/dokumen/tahun', [AdminController::class, 'simpanTahun'])->name('dokumen.tahun.store');

    // Hapus tahun tambahan dari daftar (dipindahkan dari crmc.tahun.destroy)
    Route::delete('/dokumen/tahun/{id}', [AdminController::class, 'hapusTahunDestroy'])->name('dokumen.tahun.destroy');

    // Hapus seluruh dokumen satu tahun di semua sub-bidang (dipindahkan dari crmc.hapus.tahun.semua)
    Route::post('/dokumen/hapus-semua', [AdminController::class, 'hapusDokumenTahunSemua'])->name('dokumen.hapus.semua');
});

// ============================================================
// PENTING: route dengan path LITERAL harus didaftarkan SEBELUM route
// berparameter {slug}. Laravel mencocokkan route sesuai urutan
// pendaftaran, jadi "/crmc/tahun" yang diletakkan setelah
// "/crmc/{slug}" akan tertangkap sebagai slug="tahun" dan
// memanggil crmc.update(), bukan crmc.tahun.store().
// ============================================================

// ========================
// ADMIN: Kelola Sub-Bidang (kartu pada tab tiap bidang)
// ========================
Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('bidang/sub-bidang')->name('bidang.sub-bidang.')->group(function () {
    Route::post('/', [BidangController::class, 'simpanSubBidang'])->name('simpan');
    Route::put('/{id}', [BidangController::class, 'ubahSubBidang'])->name('ubah');
    Route::delete('/{id}', [BidangController::class, 'hapusSubBidang'])->name('hapus');
});

// ADMIN: Banner navigasi bidang (panel di atas kartu sub-bidang).
Route::middleware(['auth', 'admin', 'throttle:admin'])
    ->post('/bidang/{id}/banner', [BidangController::class, 'simpanBannerBidang'])
    ->name('bidang.banner.simpan');

// ========================
// ADMIN: Management Tahun Anggaran
// Catatan urutan: lihat catatan di atas soal path literal vs {slug}.
Route::post('/crmc/tahun', [CrmcController::class, 'tambahTahun'])->middleware('throttle:admin')->name('crmc.tahun.store');
Route::delete('/crmc/tahun/{id}', [CrmcController::class, 'hapusTahun'])->middleware('throttle:admin')->name('crmc.tahun.destroy');

// ========================
// ADMIN: Hapus Dokumen per Tahun
// ========================

// Hapus dokumen tahun tertentu di seluruh sub-bidang
Route::post('/crmc/hapus-dokumen-tahun', [CrmcController::class, 'hapusDokumenTahunSemua'])->middleware('throttle:admin')->name('crmc.hapus.tahun.semua');

// Lampiran individual (path literal "lampiran" agar tidak jadi {slug})
// Berkas hanya dikirim lewat route ini supaya akses bidang dapat diperiksa
// walau berkasnya disimpan di disk privat.
Route::get('/crmc/lampiran/{id}/berkas', [CrmcController::class, 'berkasLampiran'])->name('crmc.lampiran.berkas');
Route::delete('/crmc/lampiran/{id}', [CrmcController::class, 'deleteLampiran'])->middleware('throttle:admin')->name('crmc.lampiran.delete');
Route::patch('/crmc/lampiran/{id}/keterangan', [CrmcController::class, 'updateKeterangan'])->middleware('throttle:admin')->name('crmc.lampiran.keterangan');

// Tautan Google Drive per Komponen (Komponen 1,2,3,4,5,6,8)
// Path literal "tautan-drive" didaftarkan di sini juga, sebelum
// "/crmc/{slug}", supaya tidak tertangkap sebagai slug.
Route::delete('/crmc/tautan-drive/{id}', [CrmcController::class, 'hapusTautanDrive'])->middleware('throttle:admin')->name('crmc.tautan-drive.destroy');

// Halaman Detail 8 Komponen CRMC
Route::get('/crmc/{slug}', [CrmcController::class, 'show'])->name('crmc.show');

// Proses Simpan / Pembaruan Data CRMC
Route::post('/crmc/{slug}', [CrmcController::class, 'update'])->middleware('throttle:admin')->name('crmc.update');

// Penugasan Identitas Pegawai (Khusus Admin)
Route::post('/crmc/{slug}/penugasan', [CrmcController::class, 'updatePenugasan'])->middleware('throttle:admin')->name('crmc.penugasan.update');

// Upload Dokumen per Komponen (Pegawai & Admin)
Route::post('/crmc/{slug}/upload-dokumen', [CrmcController::class, 'uploadDokumen'])
    ->middleware('throttle:uploads')
    ->name('crmc.upload.dokumen');

// Tautan Google Drive per Komponen (Pegawai & Admin)
Route::post('/crmc/{slug}/tautan-drive', [CrmcController::class, 'simpanTautanDrive'])->name('crmc.tautan-drive.store');

// Admin: Update Status Residu Risiko (Komponen 7)
Route::post('/crmc/{slug}/update-residu', [CrmcController::class, 'updateResidu'])->middleware('throttle:admin')->name('crmc.update.residu');

// Hapus dokumen satu sub-bidang pada satu tahun (opsional per kategori komponen)
Route::post('/crmc/{slug}/hapus-dokumen-tahun', [CrmcController::class, 'hapusDokumenTahunSubBidang'])->middleware('throttle:admin')->name('crmc.hapus.tahun.subbidang');

// ========================
// ADMIN: Kelola Isi Halaman Beranda
// ========================
// Rute tetap memakai middleware 'auth' supaya pengguna tak dikenal tetap
// diarahkan ke form login. Otorisasi admin ditegur ulang di dalam
// HomeController::wajibAdmin() pada setiap aksi ubah/hapus.
Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin/beranda')->name('admin.beranda.')->group(function () {
    // Gambar bagan Struktur Organisasi (menggantikan input manual peran)
    Route::post('/struktur/gambar', [HomeController::class, 'simpanGambarStruktur'])->name('struktur.gambar.simpan');
    Route::delete('/struktur/gambar', [HomeController::class, 'hapusGambarStruktur'])->name('struktur.gambar.hapus');

    // Galeri Sarana dan Prasarana
    Route::post('/galeri', [HomeController::class, 'simpanGaleri'])->name('galeri.simpan');
    Route::put('/galeri/{id}', [HomeController::class, 'ubahGaleri'])->name('galeri.ubah');
    Route::delete('/galeri/{id}', [HomeController::class, 'hapusGaleri'])->name('galeri.hapus');
    Route::post('/galeri/urutan', [HomeController::class, 'urutkanGaleri'])->name('galeri.urutan');
});

// ========================================================
// ADMIN: Dokumen Dasar Hukum (tab "Dasar Hukum" pada dashboard)
//
// Daftar regulasinya sudah dibuat lewat seeder, jadi tidak ada
// endpoint tambah/hapus regulasi. Yang bisa diubah admin hanya
// berkas scan-nya. Otorisasi admin ditegur ulang di dalam
// DokumenDasarHukumController::wajibAdmin().
// ========================================================
Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin/dasar-hukum')->name('admin.dasar-hukum.')->group(function () {
    Route::post('/{id}/berkas', [DokumenDasarHukumController::class, 'unggahBerkas'])->name('berkas.simpan');
    Route::delete('/{id}/berkas', [DokumenDasarHukumController::class, 'hapusBerkas'])->name('berkas.hapus');
});
