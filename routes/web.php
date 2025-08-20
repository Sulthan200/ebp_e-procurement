<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Web\Auth\AuthController;
use App\Http\Controllers\Web\Vendor\RegisterController;
use App\Http\Controllers\Web\Vendor\TenderController;
use App\Http\Controllers\Web\Vendor\PenawaranController;
use App\Http\Controllers\Web\Vendor\AanwijzingController;
use App\Http\Controllers\Web\Vendor\POController;
use App\Http\Controllers\Web\Vendor\DashboardVendorController;
use App\Http\Controllers\Web\Admin\DashboardAdminController;
use App\Http\Controllers\Web\Admin\VendorValidasiController;
use App\Http\Controllers\Web\Admin\PengadaanController;
use App\Http\Controllers\Web\Admin\TenderAdminController;
use App\Http\Controllers\Web\Admin\AanwijzingAdminController;
use App\Http\Controllers\Web\Admin\ReviewPenawaranAdminController;
use App\Http\Controllers\Web\Admin\PurchaseOrderController;
use App\Http\Controllers\Web\Admin\LaporanPengadaanController;
use App\Http\Controllers\Web\Admin\EvaluasiPenawaranController;
// use App\Http\Controllers\Web\Admin\LaporanEvaluasiController;
use App\Http\Controllers\Web\Admin\InvoiceController;
use App\Http\Controllers\Web\Vendor\VendorInvoiceController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\Vendor\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari-vendor', [HomeController::class, 'searchVendor']);

/** Login Page + Proses Login + Logout */
Route::middleware('redirect-if-authenticated')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->middleware('guest:web', 'guest:vendor')
        ->name('login');
});
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/** Admin Dashboard (auth:web + role:admin) */
Route::prefix('admin')->middleware(['auth:web', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard.admin');

    // ✅ Validasi Vendor
    Route::get('/validasi-vendor', [VendorValidasiController::class, 'index'])->name('admin.validasi-vendor');
    Route::post('/validasi-vendor/{id}/setujui', [VendorValidasiController::class, 'setujui'])->name('admin.vendor.setujui');
    Route::post('/validasi-vendor/{id}/tolak', [VendorValidasiController::class, 'tolak'])->name('admin.vendor.tolak');
    Route::post('/validasi-vendor/{id}/ubah-status', [VendorValidasiController::class, 'ubahStatus'])->name('admin.vendor.ubah-status');
    Route::get('/vendor-disetujui', [VendorValidasiController::class, 'disetujui'])->name('admin.vendor.disetujui');
    Route::get('/vendor-ditolak', [VendorValidasiController::class, 'ditolak'])->name('admin.vendor.ditolak');
    Route::get('/admin/vendor/{id}/detail', [VendorValidasiController::class, 'detail'])->name('admin.vendor.detail');
    Route::post('/admin/vendor/{id}/validasi-dokumen', [VendorValidasiController::class, 'validasiDokumen'])->name('admin.vendor.validasi-dokumen');
    Route::get('/vendor/{id}/riwayat', [VendorValidasiController::class, 'riwayat'])->name('admin.vendor.riwayat');
    Route::get('/vendor/{id}/riwayat/export-pdf', [VendorValidasiController::class, 'exportRiwayatPdf'])->name('admin.vendor.riwayat.simplepdf');
    Route::get('/admin/vendor/{id}/riwayat/pdf', [VendorValidasiController::class, 'exportPdf'])->name('admin.vendor.riwayat.pdf');
    Route::get('/log-aktivitas-vendor', [VendorValidasiController::class, 'logAktivitas'])->name('admin.vendor.log');
    Route::get('/log-aktivitas-vendor/export/pdf', [VendorValidasiController::class, 'exportLogPdf'])->name('admin.vendor.log.export.pdf');
    // Route::get('/laporan-evaluasi', [LaporanEvaluasiController::class, 'index'])->name('admin.laporan-evaluasi.index');
    // Route::get('/laporan-evaluasi/export-pdf', [LaporanEvaluasiController::class, 'exportPdf'])->name('admin.laporan-evaluasi.pdf');


    // ✅ Edit & Update Dokumen Vendor
    Route::get('/admin/vendor/{id}/dokumen', [VendorValidasiController::class, 'editDokumen'])->name('admin.vendor.edit-dokumen');
    Route::post('/admin/vendor/{id}/dokumen', [VendorValidasiController::class, 'updateDokumen'])->name('admin.vendor.update-dokumen');

    // ✅ Kelola Pengadaan (hanya lihat + ubah status)
    Route::get('/kelola-pengadaan', [PengadaanController::class, 'index'])->name('admin.kelola-pengadaan');
    Route::get('/kelola-pengadaan/{id}', [PengadaanController::class, 'show'])->name('admin.pengadaan.show');
    Route::post('/kelola-pengadaan/{id}/ubah-status', [PengadaanController::class, 'ubahStatus'])->name('admin.pengadaan.ubah-status');

    // ✅ Tender 
    Route::get('/tender', [TenderAdminController::class, 'index'])->name('admin.tender.index');
    Route::get('/tender/create', [TenderAdminController::class, 'create'])->name('admin.tender.create');
    Route::post('/tender/store', [TenderAdminController::class, 'store'])->name('admin.tender.store');
    Route::get('/tender/{id}/edit', [TenderAdminController::class, 'edit'])->name('admin.tender.edit');
    Route::put('/tender/{id}', [TenderAdminController::class, 'update'])->name('admin.tender.update');
    Route::delete('/tender/{id}', [TenderAdminController::class, 'destroy'])->name('admin.tender.destroy');
    Route::get('/tender/{id}', [TenderAdminController::class, 'show'])->name('admin.tender.show');

    // ✅ Aanwijzing Admin
    // Nested route aanwijzing dalam tender
    // Menampilkan semua jadwal aanwijzing dari seluruh tender
    Route::get('/aanwijzing', [AanwijzingAdminController::class, 'index'])->name('admin.aanwijzing.index');
    Route::get('/aanwijzing/create', [AanwijzingAdminController::class, 'create'])->name('admin.aanwijzing.create');
    Route::post('/aanwijzing', [AanwijzingAdminController::class, 'store'])->name('admin.aanwijzing.store');
    Route::get('/aanwijzing/{id}', [AanwijzingAdminController::class, 'show'])->name('admin.aanwijzing.show');
    Route::get('/aanwijzing/{id}/edit', [AanwijzingAdminController::class, 'edit'])->name('admin.aanwijzing.edit');
    Route::put('/aanwijzing/{id}', [AanwijzingAdminController::class, 'update'])->name('admin.aanwijzing.update');
    Route::delete('/aanwijzing/{id}', [AanwijzingAdminController::class, 'destroy'])->name('admin.aanwijzing.destroy');
    Route::post('/aanwijzing/{id}/kehadiran', [AanwijzingAdminController::class, 'markKehadiran'])->name('admin.aanwijzing.kehadiran');

    // ✅ Review Penawaran (hanya tampil)
    Route::get('/penawaran', [ReviewPenawaranAdminController::class, 'index'])->name('admin.penawaran.index');
    Route::get('/penawaran/{id}', [ReviewPenawaranAdminController::class, 'show'])->name('admin.penawaran.show');
    Route::get('/penawaran/histori/{tenderId}', [ReviewPenawaranAdminController::class, 'histori'])->name('admin.penawaran.histori');
    Route::put('/penawaran/{id}/tolak', [ReviewPenawaranAdminController::class, 'tolak'])->name('admin.penawaran.tolak');

    // ✅ Evaluasi Berbobot (Teknis + Harga)
    Route::get('/evaluasi', [EvaluasiPenawaranController::class, 'index'])->name('admin.evaluasi.index');
    Route::get('/evaluasi-penawaran/{tenderId?}', [EvaluasiPenawaranController::class, 'index'])->name('admin.evaluasi.index');
    Route::get('/evaluasi-penawaran/penawaran/{id}/edit', [EvaluasiPenawaranController::class, 'edit'])->name('admin.evaluasi.edit');
    Route::put('/evaluasi-penawaran/penawaran/{id}', [EvaluasiPenawaranController::class, 'update'])->name('admin.evaluasi.update');
    Route::get('/evaluasi-penawaran/{tenderId}/export-pdf', [EvaluasiPenawaranController::class, 'exportPerTenderPdf'])->name('admin.evaluasi.export-pdf');
    Route::post('/evaluasi-penawaran/{id}/set-menang', [EvaluasiPenawaranController::class, 'setMenang'])->name('admin.evaluasi.setMenang');
    Route::post('/evaluasi/menang/{id}', [EvaluasiPenawaranController::class, 'setMenang'])->name('admin.evaluasi.setMenang');


    // ✅ Evaluasi Manual (jika masih digunakan)
    Route::get('/penawaran/{id}/evaluasi', [EvaluasiPenawaranController::class, 'create'])->name('admin.evaluasi.create');
    // ❌ Tidak ada route store karena tidak ada method store
    Route::put('/penawaran/{id}/evaluasi', [EvaluasiPenawaranController::class, 'update'])->name('admin.evaluasi.update');

    // ✅ Terbitkan PO (form upload)
    Route::get('/po', [PurchaseOrderController::class, 'index'])->name('admin.po.index');
    Route::get('/po/{penawaran}/create', [PurchaseOrderController::class, 'create'])
        ->middleware('check.penawaran.diterima')
        ->name('admin.po.create');
    Route::post('/po/{penawaran}/store', [PurchaseOrderController::class, 'store'])
        ->middleware('check.penawaran.diterima')
        ->name('admin.po.store');

    // ✅ List, Edit, Delete, PDF
    Route::get('/po/daftar', [PurchaseOrderController::class, 'list'])->name('admin.po.list');
    Route::get('/po/{id}/edit', [PurchaseOrderController::class, 'edit'])->name('admin.po.edit');
    Route::put('/po/{id}', [PurchaseOrderController::class, 'update'])->name('admin.po.update');
    Route::delete('/po/{id}', [PurchaseOrderController::class, 'destroy'])->name('admin.po.destroy');
    Route::get('/po/export/pdf', [PurchaseOrderController::class, 'exportPdf'])->name('admin.po.export.pdf');
    Route::get('/po/{id}/export-pdf', [PurchaseOrderController::class, 'exportDetailPdf'])->name('admin.po.detail.pdf');

    Route::get('/laporanpengadaan', [LaporanPengadaanController::class, 'index'])->name('admin.laporanpengadaan.index');
    Route::get('/laporanpengadaan/export/pdf', [LaporanPengadaanController::class, 'exportPdf'])->name('admin.laporanpengadaan.pdf');

    // ✅ Invoice
   // Untuk admin (contoh)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('admin.invoice.index');
    Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('admin.invoice.show');
    Route::get('/invoice/export/{id}', [InvoiceController::class, 'exportPdf'])->name('admin.invoice.export');
    Route::delete('/invoice/{id}', [InvoiceController::class, 'destroy'])->name('admin.invoice.destroy');
    Route::put('/admin/invoice/{id}/status/{status}', [InvoiceController::class, 'setStatus'])->name('admin.invoice.setStatus');


    // Jika ada verifikasi invoice
    Route::post('/invoice/verifikasi/{id}', [InvoiceController::class, 'verifikasi'])->name('admin.invoice.verifikasi');
});


});

/** Vendor Registration */
Route::get('/vendor/register', fn() => view('vendor.register'));
Route::post('/vendor/request-registration', [RegisterController::class, 'requestRegistration']);
Route::get('/vendor/register2', [RegisterController::class, 'showCompleteForm']);
Route::post('/vendor/register2', [RegisterController::class, 'submitCompleteForm']);
Route::get('/vendor/register3', [RegisterController::class, 'showFinalForm']);
Route::post('/vendor/register3', [RegisterController::class, 'submitFinalForm']);
Route::post('/vendor/register', [RegisterController::class, 'register']);

/** Vendor Dashboard & Fitur */
Route::prefix('vendor')->middleware(['auth:vendor', 'role:vendor'])->group(function () {
    Route::get('/dashboard', [DashboardVendorController::class, 'index'])->name('dashboard.vendor');

    Route::get('/tender', [TenderController::class, 'index'])->name('vendor.tender.index');
    Route::get('/tender/{id}', [TenderController::class, 'show'])->name('vendor.tender.detail');

    Route::middleware('check.dokumen.vendor')->group(function () {
        Route::get('/penawaran', [PenawaranController::class, 'index'])->name('vendor.penawaran.index');
        Route::get('/penawaran/{id}', [PenawaranController::class, 'show'])->name('vendor.penawaran.detail');
        Route::post('/penawaran/store', [PenawaranController::class, 'store'])->name('vendor.penawaran.store');
        Route::get('/penawaran/{id}/edit', [PenawaranController::class, 'edit'])->name('vendor.penawaran.edit');
        Route::post('/penawaran/{id}/update', [PenawaranController::class, 'update'])->name('vendor.penawaran.update');
    });

    Route::get('/aanwijzing', [AanwijzingController::class, 'index'])->name('vendor.aanwijzing.index');
    Route::get('/aanwijzing/{id}', [AanwijzingController::class, 'show'])->name('vendor.aanwijzing.show');
    Route::post('/aanwijzing/{id}/konfirmasi', [AanwijzingController::class, 'konfirmasiHadir'])->name('vendor.aanwijzing.konfirmasi');

    Route::get('/po', [POController::class, 'index'])->name('vendor.po.index');
    Route::get('/po/export/pdf', [POController::class, 'exportPdf'])->name('vendor.po.export.pdf');
    Route::get('/po/{id}', [POController::class, 'show'])->name('vendor.po.detail');
    Route::get('/po/{id}/export-pdf', [POController::class, 'exportDetailPdf'])->name('vendor.po.detail.pdf');

    Route::get('/dokumen-legalitas', [\App\Http\Controllers\Web\Vendor\DokumenController::class, 'edit'])->name('vendor.dokumen.edit');
    Route::post('/dokumen-legalitas', [\App\Http\Controllers\Web\Vendor\DokumenController::class, 'update'])->name('vendor.dokumen.update');

    // invoice
     Route::get('/invoice', [VendorInvoiceController::class, 'index'])->name('vendor.invoice.index');
    Route::get('/invoice/create', [VendorInvoiceController::class, 'create'])->name('vendor.invoice.create');
    Route::post('/invoice', [VendorInvoiceController::class, 'store'])->name('vendor.invoice.store');
    Route::get('/invoice/{id}', [VendorInvoiceController::class, 'show'])->name('vendor.invoice.show');
    Route::delete('/invoice/{id}', [VendorInvoiceController::class, 'destroy'])->name('vendor.invoice.destroy');
    Route::get('/invoice/{id}/cetak', [VendorInvoiceController::class, 'exportPdf'])->name('vendor.invoice.export');

    Route::get('/profile', [ProfileController::class, 'index'])->name('vendor.profile.index');

    Route::get('/ubah-password', [ProfileController::class, 'showResetForm'])->name('vendor.password.form');
    Route::post('/ubah-password', [ProfileController::class, 'resetPassword'])->name('vendor.password.update');

});

Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
/** Email Test */
Route::get('/test-email', function () {
    Mail::raw('Coba kirim email dari Laravel', function ($message) {
        $message->to('EMAILKAMU@gmail.com')->subject('Tes Kirim Email');
    });
    return 'Email dikirim';
});

/** Cek Session Vendor */
Route::get('/cek-session-vendor', function () {
    return response()->json([
        'guard' => 'vendor',
        'vendor' => auth('vendor')->user(),
    ]);
})->middleware(['auth:vendor', 'role:vendor']);
