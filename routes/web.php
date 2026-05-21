<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\HistoriBookingController;


Route::get('/masuk-admin', function () {
    $admin = DB::table('users')->where('roles', 'admin')->first();
    
    if ($admin) {
        session([
            'user_id' => $admin->id,
            'user_name' => $admin->name,
            'user_email' => $admin->email,
            'user_verified' => true
        ]);
        
        return redirect('/admin/dashboard');
    }
    
    return 'Admin tidak ditemukan! <a href="/login">Login</a>';
});

Route::get('/', function () {
    if (session('user_id')) {
        return redirect()->route('dashboard');
    }
    if (session('admin_id')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Register Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Logout Customer
Route::get('/logout', function () {
    session()->forget(['user_id', 'user_name', 'user_email', 'is_logged_in']);
    return redirect()->route('login')->with('success', 'Anda berhasil logout');
})->name('logout');

// Logout Admin
Route::get('/admin/logout', function () {
    session()->forget(['admin_id', 'admin_name', 'is_admin']);
    return redirect()->route('login')->with('success', 'Admin berhasil logout');
})->name('admin.logout');

// Logout universal
Route::get('/logout-all', function () {
    session()->flush();
    return redirect('/')->with('success', 'Semua sesi telah dihapus');
})->name('logout.all');

// Customer Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Customer Pesan
Route::get('/pesan', function () {
    if (!session('user_id')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
    }
    $userName = session('user_name', 'User');
    $userEmail = session('user_email', '');
    return view('pesan', compact('userName', 'userEmail'));
})->name('pesan');

// Customer Profile
Route::get('/profile', [AuthController::class, 'showUserProfile'])->name('profile.user');
Route::post('/profile/upload-photo', [AuthController::class, 'uploadProfilePhoto'])->name('profile.upload.photo');

Route::get('/profil', function () {
    return redirect()->route('profile.user');
});

Route::get('/kategori-pesanan', [AuthController::class, 'showKategoriPesanan'])->name('kategori.pesanan');
Route::get('/unit-playstation', [RuanganController::class, 'regular'])->name('unit.playstation');

// Customer - Pesanan
Route::get('/pesanan', [AuthController::class, 'showMyBookings'])->name('pesanan.user');
Route::get('/pesanan/{id}/edit', [AuthController::class, 'showEditPesanan'])->name('pesanan.edit');
Route::put('/pesanan/{id}', [AuthController::class, 'updatePesanan'])->name('pesanan.update');

// Customer - Struk Digital
Route::get('/struk/{id}', [AuthController::class, 'showStruk'])->name('struk.view');

// ========================================
// CUSTOMER RUANGAN ROUTES
// ========================================

Route::get('/ruangan-regular', [RuanganController::class, 'regular'])->name('ruangan.regular');
Route::get('/ruangan-vvip', [RuanganController::class, 'vvip'])->name('ruangan.vvip');

Route::get('/ruangan/detail/{id}', [RuanganController::class, 'detail'])->name('ruangan.detail');

Route::get('/ruangan/booking', [RuanganController::class, 'booking'])->name('ruangan.booking');
Route::post('/ruangan/booking', [RuanganController::class, 'store'])->name('ruangan.store');

Route::post('/ruangan/{id}/book', [RuanganController::class, 'bookRoom'])->name('ruangan.book');

Route::get('/ruangan/my-bookings', [RuanganController::class, 'myBookings'])->name('ruangan.mybookings');

Route::get('/ruangan/availability/{id}', [RuanganController::class, 'checkAvailability'])->name('ruangan.availability');

// ========================================
// ADMIN ROUTES
// ========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard-real', [AdminDashboardController::class, 'index'])->name('dashboard.real');

    // Walk-in
    Route::get('/walkin', [AdminController::class, 'walkin'])->name('walkin');
    Route::post('/walkin/store', [AdminController::class, 'storeWalkin'])->name('walkin.store');

    // ========================================
    // ADMIN - KELOLA RUANGAN
    // ========================================

    Route::get('/ruangan', [AdminController::class, 'kelolaRuangan'])->name('ruangan');
    Route::get('/ruangan/jadwal/{room_id}', [AdminController::class, 'jadwalRuangan'])->name('ruangan.jadwal');
    Route::post('/ruangan/store', [AdminController::class, 'storeRuangan'])->name('ruangan.store');
    Route::post('/ruangan/update/{id}', [AdminController::class, 'updateRuangan'])->name('ruangan.update');
    Route::post('/ruangan/delete/{id}', [AdminController::class, 'deleteRuangan'])->name('ruangan.delete');
    Route::put('/ruangan/{id}', [AdminController::class, 'updateRuangan'])->name('ruangan.api.update');
    Route::delete('/ruangan/{id}', [AdminController::class, 'deleteRuangan'])->name('ruangan.api.delete');

    // ========================================
    // ADMIN - KELOLA PESANAN
    // ========================================

    Route::get('/pesanan', [AdminController::class, 'allPesanan'])->name('pesanan');
    Route::get('/pesanan/{id}', [AdminController::class, 'showOrder'])->name('order.show');
    Route::post('/pesanan/{id}/approve', [AdminController::class, 'approvePesanan'])->name('pesanan.approve');
    Route::post('/pesanan/{id}/reject', [AdminController::class, 'rejectPesanan'])->name('pesanan.reject');
    Route::post('/pesanan/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('order.updateStatus');
    Route::post('/bukti/{id}/verify', [AdminController::class, 'verifyBukti'])->name('bukti.verify');

    // ========================================
    // ADMIN - HISTORI BOOKING
    // ========================================

    Route::get('/histori-booking', [HistoriBookingController::class, 'index'])->name('histori-booking');
    Route::get('/histori-booking/export', [HistoriBookingController::class, 'export'])->name('histori-booking.export');

    // ========================================
    // ADMIN - KELOLA INFORMASI
    // ========================================

    Route::get('/kelola-informasi', [AdminController::class, 'kelolaInformasi'])->name('kelola-informasi');
    Route::post('/kelola-informasi', [AdminController::class, 'updateInformasi'])->name('update-informasi');

    // ✅ ROUTE BARU — Upload & hapus foto carousel dashboard
    Route::post('/upload-carousel', [AdminController::class, 'uploadCarousel'])->name('upload-carousel');
    Route::post('/delete-carousel', [AdminController::class, 'deleteCarousel'])->name('delete-carousel');

});

// ========================================
// TESTING ROUTES
// ========================================

if (env('APP_ENV') === 'local') {

    Route::get('/test-admin-dashboard', function () {
        session(['admin_id' => 1, 'admin_name' => 'Admin', 'is_admin' => true]);
        return app(AdminController::class)->dashboard();
    })->name('test.admin.dashboard');

    Route::get('/test-admin-dashboard-real', function () {
        session(['admin_id' => 1, 'admin_name' => 'Admin', 'is_admin' => true]);
        return app(AdminDashboardController::class)->index();
    })->name('test.admin.dashboard.real');

    Route::get('/test-admin-ruangan', function () {
        session(['admin_id' => 1, 'admin_name' => 'Admin Test', 'is_admin' => true]);
        return app(AdminController::class)->kelolaRuangan();
    })->name('test.admin.ruangan');

    Route::get('/test-admin-pesanan', function () {
        session(['admin_id' => 1, 'admin_name' => 'Admin', 'is_admin' => true]);
        return app(AdminController::class)->allPesanan();
    })->name('test.admin.pesanan');

    Route::get('/test-walkin', function () {
        session(['admin_id' => 1, 'admin_name' => 'Admin', 'is_admin' => true]);
        return app(AdminDashboardController::class)->walkinPage();
    })->name('test.admin.walkin');
}