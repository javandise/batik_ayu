<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product}', [StorefrontController::class, 'product'])->name('product.show');
Route::get('/panduan-ukuran', [PageController::class, 'sizeGuide'])->name('pages.size-guide');

Route::get('/keranjang', [StorefrontController::class, 'cart'])->name('cart.index');
Route::post('/keranjang', [StorefrontController::class, 'add'])->name('cart.add');
Route::patch('/keranjang', [StorefrontController::class, 'update'])->name('cart.update');
Route::delete('/keranjang', [StorefrontController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang/semua', [StorefrontController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [StorefrontController::class, 'checkout'])->name('checkout.store');
Route::get('/pesanan/{number}', [StorefrontController::class, 'order'])->name('storefront.order');
Route::post('/lacak-pesanan', [StorefrontController::class, 'track'])->name('storefront.track');
Route::get('/pesanan/{number}/bayar', [PaymentController::class, 'pay'])->name('payment.pay');
Route::get('/pembayaran/kembali', [PaymentController::class, 'return'])->name('payment.return');
Route::post('/pembayaran/callback', [PaymentController::class, 'callback'])->name('payment.callback');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{article}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/tentang-kami', [PageController::class, 'about'])->name('pages.about');
Route::get('/hubungi-kami', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/hubungi-kami', [PageController::class, 'storeReservation'])->name('contact.store');
Route::post('/newsletter', [PageController::class, 'subscribe'])->name('newsletter.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('auth.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('auth.logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
    Route::patch('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::get('/akun/pesanan/{order}', [AccountController::class, 'show'])->name('account.orders.show');
    Route::post('/akun/ulasan', [AccountController::class, 'storeReview'])->name('account.reviews.store');
    Route::patch('/akun/pesanan/{order}/batal', [AccountController::class, 'cancel'])->name('account.orders.cancel');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', AdminProductController::class)->names('products')->parameters(['produk' => 'product']);
    Route::post('produk/{product}/varian', [AdminProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::patch('varian/{variant}', [AdminProductController::class, 'updateVariant'])->name('products.variants.update');
    Route::delete('varian/{variant}', [AdminProductController::class, 'destroyVariant'])->name('products.variants.destroy');

    Route::resource('kategori', CategoryController::class)->except('show')->names('categories')->parameters(['kategori' => 'category']);
    Route::resource('artikel', ArticleController::class)->except('show')->names('articles')->parameters(['artikel' => 'article']);

    Route::get('pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('pesanan/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::delete('pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('reservasi', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservasi/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
    Route::patch('reservasi/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
    Route::delete('reservasi/{reservation}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletters.index');
    Route::delete('newsletter/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');

    Route::get('ulasan', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('ulasan/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
    Route::delete('ulasan/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

});
