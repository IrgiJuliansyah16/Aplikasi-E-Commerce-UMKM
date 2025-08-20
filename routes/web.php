<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembayaranController;

/*
|--------------------------------------------------------------------------
| Home & Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('produk/{category}', [HomeController::class, 'produk'])->name('home.produk');
Route::get('kategori/{category}', [HomeController::class, 'kategori'])->name('home.kategori');
Route::get('search', [HomeController::class, 'search'])->name('home.search');
Route::get('home', [HomeController::class, 'redir_admin'])->name('home.redir_admin');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
    Route::get('/home', [CustomerController::class, 'index'])->name('customer.home');
    Route::get('/dashboard', [CustomerController::class, 'redir_dashboard'])->name('customer.dashboard');

    // Produk & Kategori
    Route::get('/kategori/{id}', [CustomerController::class, 'kategori'])->name('customer.kategori');
    Route::get('/produk/{id}', [CustomerController::class, 'produk'])->name('customer.produk');
    Route::get('/produk-by-store/{id}', [CustomerController::class, 'produkByStore'])->name('customer.produk_by_store');
    Route::get('/search', [CustomerController::class, 'search'])->name('customer.search');

    // Profil
    Route::get('/profil', [CustomerController::class, 'profil'])->name('customer.profil');
    Route::post('/profil/update', [CustomerController::class, 'update_profil'])->name('customer.update_profil');

    // Keranjang
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('customer.keranjang');
    Route::post('/keranjang/add/{id}', [CustomerController::class, 'addToCart'])->name('customer.add_to_cart');
    Route::post('/keranjang/remove/{id}', [CustomerController::class, 'removeFromCart'])->name('customer.remove_from_cart');
    Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/beli-sekarang/{id}', [KeranjangController::class, 'beliSekarang'])->name('keranjang.beli_sekarang');
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/keranjang/update', [KeranjangController::class, 'update'])->name('keranjang.update');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
    Route::post('/pembayaran/generate-snap-token', [PembayaranController::class, 'generateSnapToken'])->name('pembayaran.generate_snap_token');
    Route::get('/pembayaran/sukses', [PembayaranController::class, 'showPaymentSuccess'])->name('pembayaran.sukses');

    // Toko
    Route::get('/toko/{id}', [CustomerController::class, 'toko'])->name('customer.toko');
    // Toko
    Route::post('/follow/{storeId}', [CustomerController::class, 'follow'])->name('customer.follow');
    Route::post('/unfollow/{storeId}', [CustomerController::class, 'unfollow'])->name('customer.unfollow');
    Route::get('/toko/{id}/produk', [CustomerController::class, 'produkByStore'])->name('customer.toko.produk');
    Route::get('/produk-by-store/{id}', [CustomerController::class, 'produkByStore'])->name('customer.produk_by_store');

    // Rating & Review
    Route::get('/rating-review', [CustomerController::class, 'ratingReview'])->name('customer.rating_review');
    Route::post('/rating-review/submit', [CustomerController::class, 'submitRatingReview'])->name('customer.rating_review.submit');

    // Sales Report
    Route::get('/sales-report', [CustomerController::class, 'salesReport'])->name('customer.sales_report');
    Route::get('/sales-report/export', [CustomerController::class, 'exportSalesReport'])->name('customer.sales.report.export');

    // Order History
    Route::get('/order-history', [CustomerController::class, 'orderHistory'])->name('customer.order_history');
    Route::post('/order-history/{id}/received', [CustomerController::class, 'markOrderReceived'])->name('customer.order_history.received');

    // Chat
    Route::get('/chat/{userId}', [ChatController::class, 'customerChat'])->name('customer.chat.index');
    Route::get('/chat', [ChatController::class, 'customerChatRooms'])->name('chat.rooms');
    Route::get('/chat/{userId}/{productId?}', [ChatController::class, 'customerChat'])->name('chat.show');
    Route::post('/chat/send', [ChatController::class, 'customerSendMessage'])->name('chat.send');
    Route::post('/chat/message/delete/{id}', [ChatController::class, 'deleteMessage'])->name('chat.message.delete');
});


/*
|--------------------------------------------------------------------------
| Seller Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:seller'])->prefix('seller')->group(function () {
    Route::get('/', [SellerController::class, 'index'])->name('seller.home');

    // Toko & Produk
    Route::get('/toko', [SellerController::class, 'toko'])->name('seller.toko');
    Route::prefix('produk')->group(function () {
        Route::get('/', [SellerController::class, 'produk'])->name('seller.produk');
        Route::post('create', [SellerController::class, 'createProduk'])->name('seller.create_produk');
        Route::post('edit', [SellerController::class, 'edit_produk'])->name('seller.edit_produk');
        Route::post('update', [SellerController::class, 'update_produk'])->name('seller.update_produk');
        Route::get('delete/{id}', [SellerController::class, 'deleteProduk'])->name('seller.delete_produk');
    });

    // Kategori
    Route::prefix('kategori')->group(function () {
        Route::get('/', [SellerController::class, 'kategori'])->name('seller.kategori');
        Route::post('create', [SellerController::class, 'create_kategori'])->name('seller.create_kategori');
        Route::post('update', [SellerController::class, 'update_kategori'])->name('seller.update_kategori');
        Route::get('delete/{id}', [SellerController::class, 'delete_kategori'])->name('seller.delete_kategori');
    });

    // Profil
    Route::prefix('profil')->group(function () {
        Route::get('/', [SellerController::class, 'profil'])->name('seller.profil');
        Route::post('update', [SellerController::class, 'update_profil'])->name('seller.update_profil');
    });

    // Laporan & Pesanan
    Route::get('/sales-report', [SellerController::class, 'salesReport'])->name('seller.sales_report');
    Route::get('/sales-report/export', [SellerController::class, 'exportSalesReport'])->name('seller.sales.report.export');
    Route::get('/orders', [SellerController::class, 'orders'])->name('seller.orders');
    Route::put('/orders/{id}/status', [SellerController::class, 'updateOrderStatus'])->name('seller.orders.updateStatus');
    Route::get('/seller/orders/{id}/show', [SellerController::class, 'showOrderDetail'])->name('seller.orders.show');


    // Notifikasi
    Route::get('/notifications', [SellerController::class, 'notifications'])->name('seller.notifications');
    Route::post('/notifications/mark-read', function () {
        $user = auth()->user();
        \App\Models\Notification::where('seller_id', $user->id)->update(['is_read' => true]);
        return redirect()->back();
    })->name('seller.notifications.markRead');
    // web.php
    Route::post('/seller/notifications/mark-single-read', [SellerController::class, 'markSingleRead'])
        ->name('seller.notifications.markSingleRead');


    // Rating & Chat
    Route::get('/rating-review', [SellerController::class, 'ratingReview'])->name('seller.rating_review');
    Route::get('/chat', [ChatController::class, 'sellerChatRooms'])->name('seller.chat.rooms');
    Route::get('/chat/{userId}/{productId?}', [ChatController::class, 'sellerChat'])->name('seller.chat');
    Route::post('/chat/send', [ChatController::class, 'sellerSendMessage'])->name('seller.chat.send');
    Route::get('/chat/fetch-new/{userId}/{lastId}', [ChatController::class, 'fetchNew'])->name('chat.fetchNew');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.home');

    // Sales Report
    Route::get('/sales-report', [AdminController::class, 'salesReport'])->name('admin.sales_report');
    Route::get('/sales-report/export', [AdminController::class, 'exportSalesReport'])->name('admin.sales.report.export');

    // Produk
    Route::prefix('produk')->group(function () {
        Route::get('/', [AdminController::class, 'produk'])->name('admin.produk');
        Route::post('create', [AdminController::class, 'create_produk'])->name('admin.create_produk');
        Route::post('edit', [AdminController::class, 'edit_produk'])->name('admin.edit_produk');
        Route::post('update', [AdminController::class, 'update_produk'])->name('admin.update_produk');
        Route::get('delete/{category}', [AdminController::class, 'delete_produk'])->name('admin.delete_produk');
    });

    // Kategori
    Route::prefix('kategori')->group(function () {
        Route::get('/', [AdminController::class, 'kategori'])->name('admin.kategori');
        Route::post('create', [AdminController::class, 'create_kategori'])->name('admin.create_kategori');
        Route::post('update', [AdminController::class, 'update_kategori'])->name('admin.update_kategori');
        Route::get('delete/{category}', [AdminController::class, 'delete_kategori'])->name('admin.delete_kategori');
    });

    // User Management
    Route::prefix('users')->group(function () {
        Route::get('/{role}', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/{role}/create', [AdminController::class, 'create_user_form'])->name('admin.create_user_form');
        Route::post('/{role}/create', [AdminController::class, 'create_user'])->name('admin.create_user');
        Route::get('/edit/{id}', [AdminController::class, 'edit_user_form'])->name('admin.edit_user_form');
        Route::put('/update/{id}', [AdminController::class, 'update_user'])->name('admin.update_user');
        Route::get('/delete/{id}', [AdminController::class, 'delete_user'])->name('admin.delete_user');
        Route::get('/view/{id}', [AdminController::class, 'view_user'])->name('admin.view_user');

        // Password reset by admin
        Route::get('/reset-password/{id}', [AdminController::class, 'showResetPasswordForm'])->name('admin.show_reset_password_form');
        Route::post('/reset-password/{id}', [AdminController::class, 'resetUserPassword'])->name('admin.reset_user_password');
    });

    // Profil
    Route::prefix('profil')->group(function () {
        Route::get('/', [AdminController::class, 'profil'])->name('admin.profil');
        Route::post('update', [AdminController::class, 'update_profil'])->name('admin.update_profil');
    });

    // Review
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
    Route::put('/reviews/{id}/approve', [AdminController::class, 'approveReview'])->name('admin.reviews.approve');
    Route::delete('/reviews/{id}', [AdminController::class, 'deleteReview'])->name('admin.reviews.delete');
    Route::get('/sales-report', [AdminController::class, 'salesReport'])->name('admin.sales_report');
    Route::get('/sales-report/export', [AdminController::class, 'exportSalesReport'])->name('sales.export');
    Route::get('notifications/read/{id}', [AdminController::class, 'readNotification'])->name('notifications.read');
});
