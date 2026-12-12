
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PenghuniDashboardController;
use App\Http\Controllers\PenghuniSewaController;
use App\Http\Controllers\PenghuniPembayaranController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\ContractExtensionController;
use App\Http\Controllers\AdminContractExtensionController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/admin/dashboard', [DashboardController::class, 'adminIndex'])
        ->name('admin.dashboard');

    // Perpanjangan penghuni
    Route::get(
        '/penghuni/sewa/{contract}/perpanjangan',
        [ContractExtensionController::class, 'create']
    )->name('penghuni.sewa.perpanjangan');

    Route::post(
        '/penghuni/sewa/{contract}/perpanjangan',
        [ContractExtensionController::class, 'store']
    )->name('penghuni.sewa.perpanjangan.store');

    // Area admin
    Route::prefix('admin')->name('admin.')->group(function () {

        // Properti Kost & hapus foto satuan
        Route::delete('properties/photos/{photo}', [PropertyController::class, 'destroyPhoto'])
            ->name('properties.photos.destroy');

        Route::resource('properties', PropertyController::class)
            ->names('properties');

        Route::resource('room-types', RoomTypeController::class)
            ->names('room-types');

        // Unit Kamar & hapus foto satuan
        Route::delete('rooms/photos/{photo}', [RoomController::class, 'destroyPhoto'])
            ->name('rooms.photos.destroy');

        Route::resource('rooms', RoomController::class)
            ->names('rooms');

        Route::resource('contracts', ContractController::class)
            ->names('contracts');

        Route::resource('invoices', InvoiceController::class)
            ->names('invoices');

        Route::resource('payments', PaymentController::class)
            ->only(['index', 'create', 'store', 'destroy'])
            ->names('payments');

        Route::get(
            '/payments/{payment}/receipt',
            [PaymentController::class, 'receipt']
        )->name('payments.receipt');

        Route::post(
            '/payments/{payment}/verify',
            [PaymentController::class, 'verify']
        )->name('payments.verify');

        Route::post(
            '/payments/{payment}/reject',
            [PaymentController::class, 'reject']
        )->name('payments.reject');

        Route::resource('maintenance', MaintenanceController::class)
            ->names('maintenance');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::get('/notifikasi/create', [NotifikasiController::class, 'create'])
            ->name('notifikasi.create');

        Route::post('/notifikasi', [NotifikasiController::class, 'store'])
            ->name('notifikasi.store');

        // Profil Admin & Pengaturan Kost
        Route::get('/profil', [AdminProfileController::class, 'edit'])
            ->name('profil.edit');
        Route::put('/profil', [AdminProfileController::class, 'update'])
            ->name('profil.update');
        Route::put('/profil/password', [AdminProfileController::class, 'updatePassword'])
            ->name('profil.password');

        // Perpanjangan admin
        Route::get(
            '/perpanjangan',
            [AdminContractExtensionController::class, 'index']
        )->name('perpanjangan.index');

        Route::post(
            '/perpanjangan/{extension}/approve',
            [AdminContractExtensionController::class, 'approve']
        )->name('perpanjangan.approve');

        Route::post(
            '/perpanjangan/{extension}/reject',
            [AdminContractExtensionController::class, 'reject']
        )->name('perpanjangan.reject');
    });

    // ===== Area Penghuni =====
    Route::get(
        '/penghuni/dashboard',
        [PenghuniDashboardController::class, 'index']
    )->name('penghuni.dashboard');

    // Detail Kamar untuk Penghuni
    Route::get('/penghuni/kamar/{room}', [PenghuniSewaController::class, 'showRoom'])
        ->name('penghuni.kamar.show');

    Route::resource('penghuni/sewa', PenghuniSewaController::class)
        ->parameters(['sewa' => 'contract'])
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->names('penghuni.sewa');

    Route::post(
        '/notifikasi/{id}/baca',
        [PenghuniDashboardController::class, 'bacaNotifikasi']
    )->name('penghuni.notifikasi.baca');

    Route::get(
        '/penghuni/tagihan',
        [PenghuniDashboardController::class, 'tagihan']
    )->name('penghuni.tagihan');

    Route::get(
        '/penghuni/tagihan/{invoice}/bayar',
        [PenghuniPembayaranController::class, 'create']
    )->name('penghuni.tagihan.bayar');

    Route::post(
        '/penghuni/tagihan/{invoice}/bayar',
        [PenghuniPembayaranController::class, 'store']
    )->name('penghuni.tagihan.bayar.store');

    Route::get(
        '/penghuni/pembayaran',
        [PenghuniDashboardController::class, 'pembayaran']
    )->name('penghuni.pembayaran');
    
    Route::get(
        '/penghuni/keluhan',
        [PenghuniDashboardController::class, 'keluhan']
    )->name('penghuni.keluhan');

    Route::post(
        '/penghuni/keluhan',
        [PenghuniDashboardController::class, 'store']
    )->name('penghuni.keluhan.store');

    Route::get(
        '/penghuni/notifikasi',
        [PenghuniDashboardController::class, 'notifikasi']
    )->name('penghuni.notifikasi');

    // Mengarahkan /dashboard utama ke DashboardController
    Route::get('/dashboard', [DashboardController::class, 'adminIndex'])
        ->name('dashboard');
});
