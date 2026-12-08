<?php

use App\Http\Controllers\RentalController;
use App\Http\Controllers\SupirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RentalController::class, 'home'])->name('home');

Route::get('/daftar', [RentalController::class, 'registerForm'])->name('register');
Route::post('/daftar', [RentalController::class, 'register'])->name('register.store');
Route::get('/login', [RentalController::class, 'loginForm'])->name('login');
Route::post('/login', [RentalController::class, 'login'])->name('login.store');
Route::post('/logout', [RentalController::class, 'logout'])->name('logout');
Route::post('/ai/chat', [RentalController::class, 'aiChat'])->name('ai.chat');

// Login dan logout Admin
Route::get('/admin/login', [RentalController::class, 'adminLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [RentalController::class, 'adminLogin'])
    ->name('admin.login.store');

Route::post('/admin/logout', [RentalController::class, 'adminLogout'])
    ->name('admin.logout');

Route::patch(
    '/admin/armada/{armada}/status',
    [RentalController::class, 'updateArmadaStatus']
)->name('admin.armada.status');

Route::get('/armada', [RentalController::class, 'armadas'])->name('armada.index');
Route::get('/armada/{armada}/pesan', [RentalController::class, 'createBookingForm'])->name('booking.create');
Route::post('/armada/{armada}/pesan', [RentalController::class, 'storeBooking'])->name('booking.store');
Route::get('/profil-saya', [RentalController::class, 'customerProfile'])->name('customer.profile');
Route::put('/profil-saya', [RentalController::class, 'updateCustomerProfile'])->name('customer.profile.update');
Route::put('/profil-saya/password', [RentalController::class, 'updateCustomerPassword'])->name('customer.password.update');

Route::get('/pesanan-saya', [RentalController::class, 'customerOrders'])->name('customer.orders');
Route::get('/pesanan/{p}', [RentalController::class, 'customerOrderDetail'])->name('customer.order.detail');
Route::post('/pesanan/{p}/batal', [RentalController::class, 'cancelBooking'])->name('booking.cancel');
Route::post('/pesanan/{p}/pembayaran', [RentalController::class, 'pay'])->name('booking.pay');
Route::get('/pemesanan/{p}/sync-pembayaran', [RentalController::class, 'syncPayment'])->name('booking.sync');

Route::get('/admin', [RentalController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/armada', [RentalController::class, 'adminArmadas'])->name('admin.armada');
Route::post('/admin/armada', [RentalController::class, 'saveArmada'])->name('admin.armada.store');
Route::get('/admin/armada/{armada}/edit', [RentalController::class, 'editArmada'])->name('admin.armada.edit');
Route::put('/admin/armada/{armada}', [RentalController::class, 'updateArmada'])->name('admin.armada.update');
Route::delete('/admin/armada/{armada}', [RentalController::class, 'deleteArmada'])->name('admin.armada.delete');
Route::patch('/admin/pesanan/{p}', [RentalController::class, 'updateOrder'])->name('admin.orders.update');
Route::get('/admin/sopir', [RentalController::class, 'drivers'])->name('admin.sopir');
Route::post('/admin/sopir', [RentalController::class, 'saveDriver'])->name('admin.sopir.store');
Route::patch('/admin/sopir/{sopir}/reset-password', [RentalController::class, 'resetDriverPassword'])->name('admin.sopir.reset-password');
Route::delete('/admin/sopir/{sopir}', [RentalController::class, 'deleteDriver'])->name('admin.sopir.delete');
Route::get('/admin/laporan', [RentalController::class, 'rentalReports'])->name('admin.laporan');

Route::redirect('/Supir', '/supir');

Route::prefix('supir')->name('supir.')->group(function () {
    Route::get('/login', [SupirController::class, 'loginForm'])->name('login');
    Route::post('/login', [SupirController::class, 'login'])->name('login.store');
    Route::post('/logout', [SupirController::class, 'logout'])->name('logout');
    Route::get('/', [SupirController::class, 'dashboard'])->name('dashboard');
    Route::get('/tugas', [SupirController::class, 'tasks'])->name('tugas');
    Route::get('/tugas/{p}', [SupirController::class, 'showTask'])->name('tugas.detail');
    Route::patch('/tugas/{p}/status', [SupirController::class, 'updateTaskStatus'])->name('tugas.status');


    
});

Route::post('/midtrans/callback', [RentalController::class, 'midtransCallback'])
    ->name('midtrans.callback');
