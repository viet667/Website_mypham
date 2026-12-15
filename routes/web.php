<?php

use Illuminate\Support\Facades\Route;

// ─── FRONTEND ─────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])
     ->name('home');

Route::get('/san-pham', [\App\Http\Controllers\ProductController::class, 'index'])
     ->name('products.index');

Route::get('/san-pham/{slug}', [\App\Http\Controllers\ProductController::class, 'show'])
     ->name('products.show');

Route::get('/danh-muc/{slug}', [\App\Http\Controllers\CategoryController::class, 'show'])
     ->name('categories.show');

Route::get('/flash-sale', [\App\Http\Controllers\ProductController::class, 'flashSale'])
     ->name('products.flash-sale');

Route::get('/tim-kiem', [\App\Http\Controllers\ProductController::class, 'search'])
     ->name('products.search');

Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])
     ->name('blogs.index');

Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])
     ->name('blogs.show');

Route::post('/blog/{slug}/binh-luan', [\App\Http\Controllers\BlogController::class, 'comment'])
     ->name('blogs.comment')
     ->middleware('auth');

// Giỏ hàng
Route::prefix('gio-hang')->name('cart.')->group(function () {
    Route::get('/',              [\App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/them',         [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::put('/cap-nhat/{id}', [\App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::delete('/xoa/{id}',   [\App\Http\Controllers\CartController::class, 'remove'])->name('remove');
    Route::get('/count',         [\App\Http\Controllers\CartController::class, 'count'])->name('count');
});

Route::get('/trang/{slug}', [\App\Http\Controllers\PageController::class, 'show'])
     ->name('pages.show');

// Voucher: ai cũng xem được danh sách, nhận/áp dụng phải đăng nhập
Route::get('/voucher', [\App\Http\Controllers\VoucherController::class, 'index'])
     ->name('vouchers.index');

Route::middleware('auth')->group(function () {
    Route::post('/voucher/{coupon}/nhan', [\App\Http\Controllers\VoucherController::class, 'claim'])
         ->middleware('throttle:30,1')
         ->name('vouchers.claim');
    Route::post('/coupon/ap-dung', [\App\Http\Controllers\CouponController::class, 'apply'])
         ->name('coupon.apply');
    Route::post('/coupon/bo-chon', [\App\Http\Controllers\CouponController::class, 'remove'])
         ->name('coupon.remove');
});

Route::post('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])
     ->middleware('throttle:5,1')
     ->name('newsletter.subscribe');

// ─── AUTH ──────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap',  [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [\App\Http\Controllers\AuthController::class, 'login']);
    Route::get('/dang-ky',    [\App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky',   [\App\Http\Controllers\AuthController::class, 'register']);
});

Route::post('/dang-xuat', [\App\Http\Controllers\AuthController::class, 'logout'])
     ->name('logout')
     ->middleware('auth');

// ─── KHÁCH HÀNG (phải đăng nhập) ──────────────────────────
Route::middleware('auth')->group(function () {
    // Thanh toán
    Route::get('/thanh-toan',            [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/thanh-toan/dat-hang',  [\App\Http\Controllers\CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/thanh-toan/thanh-cong/{code}', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');

    // Tài khoản
    Route::prefix('tai-khoan')->name('account.')->group(function () {
        Route::get('/',                [\App\Http\Controllers\AccountController::class, 'index'])->name('index');
        Route::put('/cap-nhat',        [\App\Http\Controllers\AccountController::class, 'update'])->name('update');
        Route::put('/doi-mat-khau',        [\App\Http\Controllers\AccountController::class, 'changePassword'])->name('password');
        Route::get('/don-hang',        [\App\Http\Controllers\AccountController::class, 'orders'])->name('orders');
        Route::get('/don-hang/{code}', [\App\Http\Controllers\AccountController::class, 'orderDetail'])->name('orders.detail');
        Route::get('/don-hang/{code}/danh-gia', [\App\Http\Controllers\AccountController::class, 'reviewForm'])->name('orders.review');
        Route::post('/don-hang/{code}/danh-gia', [\App\Http\Controllers\AccountController::class, 'submitReview'])->name('orders.review.submit');
    });

    // Yêu thích
    Route::post('/yeu-thich/{product}', [\App\Http\Controllers\WishlistController::class, 'toggle'])
         ->name('wishlist.toggle');
    Route::get('/yeu-thich', [\App\Http\Controllers\WishlistController::class, 'index'])
         ->name('wishlist.index');
});

// ─── ADMIN ─────────────────────────────────────────────────
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'admin'])
     ->group(function () {

    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
         ->name('dashboard');

    // Sản phẩm
    Route::resource('products',   \App\Http\Controllers\Admin\ProductController::class);

    // Danh mục
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Đơn hàng
    Route::resource('orders',     \App\Http\Controllers\Admin\OrderController::class)->only(['index','show']);
    Route::put('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])
         ->name('orders.status');

    // Người dùng
    Route::resource('users',      \App\Http\Controllers\Admin\UserController::class)->only(['index','show','destroy']);

    // Banner
    Route::resource('banners',    \App\Http\Controllers\Admin\BannerController::class);

    // Blog
    Route::resource('blogs',      \App\Http\Controllers\Admin\BlogController::class);

    // Bình luận blog
    Route::get('comments', [\App\Http\Controllers\Admin\BlogController::class, 'comments'])->name('comments.index');
    Route::put('comments/{comment}/toggle', [\App\Http\Controllers\Admin\BlogController::class, 'toggleComment'])->name('comments.toggle');
    Route::delete('comments/{comment}', [\App\Http\Controllers\Admin\BlogController::class, 'destroyComment'])->name('comments.destroy');

    // Đánh giá sản phẩm
    Route::get('reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Coupon
    Route::resource('coupons',    \App\Http\Controllers\Admin\CouponController::class);
});

// Chatbot
Route::post('/chatbot', [\App\Http\Controllers\ChatbotController::class, 'chat'])
     ->middleware('throttle:chatbot')
     ->name('chatbot.chat');
