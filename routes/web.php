<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\CustomerMiddleware;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminRevenueController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminReviewController ;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoyaltyController;
use App\Http\Controllers\ChatController;




use Illuminate\Support\Facades\Log;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $products = Product::all();
    return view('welcome', compact('products'));
})->name('welcome');

//api



/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Email Verification
|--------------------------------------------------------------------------
*/
Route::get('/email/verify', fn () => view('auth.verify-email'))
    ->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    Log::info('Verify route hit for user: ' . $request->user()->id);
    $request->fulfill();
    return redirect()->route('welcome')->with('success', 'Email verified!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| Admin (auth nhưng KHÔNG cần verified)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

        // Resource categories
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);

        // Resource products
        Route::resource('products', ProductController::class)->except(['index', 'show']);
    });

//quan lý tài khoản người dùng
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class);
});

// doanh thu
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/revenue', [AdminRevenueController::class,'index'])->name('revenue.index');
});
//bao cao
Route::get('/admin/reports', [AdminReportController::class, 'index'])
    ->name('admin.reports.index');

    //đánh giá sản phẩm
    Route::middleware(['auth'])->group(function () {
    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');
});
//ql danh giá(admin)

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('reviews', AdminReviewController::class)->only(['index','edit','update','destroy']);
});
// ADMIN quản lý voucher
Route::prefix('admin')->middleware('auth')->group(function(){
    Route::get('coupons', [CouponController::class,'index'])->name('admin.coupons.index');
    Route::get('coupons/create', [CouponController::class,'create'])->name('admin.coupons.create');
    Route::post('coupons', [CouponController::class,'store'])->name('admin.coupons.store');
    Route::get('coupons/{coupon}/edit', [CouponController::class,'edit'])->name('admin.coupons.edit');
    Route::put('coupons/{coupon}', [CouponController::class,'update'])->name('admin.coupons.update');
    Route::delete('coupons/{coupon}', [CouponController::class,'destroy'])->name('admin.coupons.destroy');
});
// chatbot

Route::middleware('auth')->group(function () {
    // Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/fetch', [ChatController::class, 'fetch'])->name('chat.fetch');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});


// Trang tin tức
Route::get('/news', [NewsController::class, 'index'])->name('news.index');

// về chúng tôi
Route::get('/about', [AboutController::class, 'index'])->name('aboutUs.index');

//liên hệ
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

//marketing
Route::get('/admin/marketing', [\App\Http\Controllers\MarketingController::class, 'index'])
    ->name('admin.marketing.index')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| Protected (Customer: auth + verified)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','verified'])->group(function () {

    /* --- ADMIN --- (không đổi tên route products.*, categories.*) */
   Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Quản lý đơn hàng cho admin
    Route::get   ('/admin/orders',                [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::get   ('/admin/orders/{order}',        [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::patch ('/admin/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.updateStatus');
    Route::delete('/admin/orders/{order}',        [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');

    // CRUD danh mục/sản phẩm dành cho admin
    Route::resource('categories', CategoryController::class)->except(['index','show']);
    Route::resource('products',   ProductController::class)->except(['index','show']);
});

    /* --- Khách chỉ XEM danh mục & sản phẩm --- */
    Route::resource('categories', CategoryController::class)->only(['index','show']);
    Route::resource('products',   ProductController::class)->only(['index','show']);

    /* --- KHÁCH: giỏ hàng + checkout + lịch sử đơn --- */
   Route::middleware([CustomerMiddleware::class])->group(function () {
    // CART
    Route::get   ('/cart',               [CartController::class,'index'])->name('cart.index');
    Route::post  ('/cart/add/{product}', [CartController::class,'add'])->name('cart.add');
    Route::patch ('/cart/update/{id}',   [CartController::class,'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}',   [CartController::class,'remove'])->name('cart.remove');
    Route::delete('/cart/clear',         [CartController::class,'clear'])->name('cart.clear');

    // CHECKOUT
    Route::get ('/checkout', [OrderController::class,'create'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class,'store'])->name('checkout.store');

// Thêm route để áp dụng voucher
Route::post('/checkout/apply-coupon', [OrderController::class,'applyCoupon'])->name('checkout.applyCoupon');

    // Lịch sử & chi tiết đơn (của khách)
    Route::get ('/orders',        [OrderController::class,'index'])->name('orders.index');
    Route::get ('/orders/{order}',[OrderController::class,'show'])->name('orders.show');

    // hủy được đơn (trước khi xử lý)
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
    ->name('orders.cancel');


    // MoMo
    Route::get ('/orders/{order}/pay/momo', [OrderController::class,'payAgain'])->name('orders.momo.pay');
    Route::get ('/payment/momo/callback',   [OrderController::class,'callback'])->name('payment.momo.callback');
    Route::post('/payment/momo/ipn',        [OrderController::class,'ipn'])->name('payment.momo.ipn');
});



    /* --- (Tuỳ chọn) khu vực user prefix cũ nếu bạn còn dùng --- */
    Route::prefix('user')->name('user.')->middleware('customer')->group(function () {
        Route::get('orders',      [OrderController::class,'index'])->name('orders.index');
        Route::get('orders/{id}', [OrderController::class,'show'])->name('orders.show');
    });

});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
Route::fallback(fn () => redirect()->route('welcome'));
