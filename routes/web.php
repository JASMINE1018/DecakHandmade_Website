<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomizationOptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\VariantController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Catalog\CatalogController;
use App\Http\Controllers\Catalog\DetailCatalogController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Midtrans Webhook / Callback Route
|--------------------------------------------------------------------------
*/
Route::post('midtrans/notification', [MidtransWebhookController::class, 'handle'])->name('midtrans.notification');
Route::post('midtrans/callback', [MidtransWebhookController::class, 'handle'])->name('midtrans.callback');

/*
|--------------------------------------------------------------------------
| Landing Page (Storefront)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('home', fn () => redirect()->route('home'));
Route::view('our-story', 'story.index')->name('story.index');
Route::view('sustainability', 'coming-soon.index', [
    'pageTitle' => 'Sustainability',
    'subtitle' => 'Our circular textile journey is being crafted — be the first to know when it’s available.',
    'topic' => 'Sustainability',
])->name('sustainability');
Route::view('work-with-us', 'coming-soon.index', [
    'pageTitle' => 'Work With Us',
    'subtitle' => 'Wholesale, custom production, and creative collaborations — be the first to know when it’s available.',
    'topic' => 'Work With Us',
])->name('work-with-us');
Route::view('customer-care', 'customer-care.index')->name('customer-care');

/*
|--------------------------------------------------------------------------
| Cart API (Storefront Session)
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('summary', [CartController::class, 'summary'])->name('summary');
    Route::post('items', [CartController::class, 'store'])->name('items.store');
    Route::patch('items/{key}', [CartController::class, 'update'])->name('items.update');
    Route::delete('items/{key}', [CartController::class, 'destroy'])->name('items.destroy');
});

/*
|--------------------------------------------------------------------------
| Catalog (Storefront)
|--------------------------------------------------------------------------
*/
Route::prefix('catalog')->name('catalog.')->group(function () {
    Route::get('/', [CatalogController::class, 'index'])->name('index');
    Route::get('product/{slug}', [DetailCatalogController::class, 'show'])->name('product.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

        Route::resource('products', ProductController::class)->except(['show']);
        Route::delete('products/{product}/images/{index}', [ProductController::class, 'destroyImage'])
            ->whereNumber('index')->name('products.images.destroy');
        Route::post('products/{product}/stock-adjustments', [StockAdjustmentController::class, 'store'])
            ->name('products.stock-adjustments.store');

        Route::scopeBindings()->group(function () {
            Route::post('products/{product}/variants', [VariantController::class, 'store'])->name('products.variants.store');
            Route::put('products/{product}/variants/{variant}', [VariantController::class, 'update'])->name('products.variants.update');
            Route::delete('products/{product}/variants/{variant}', [VariantController::class, 'destroy'])->name('products.variants.destroy');

            Route::post('products/{product}/customization-options', [CustomizationOptionController::class, 'store'])->name('products.customization-options.store');
            Route::put('products/{product}/customization-options/{option}', [CustomizationOptionController::class, 'update'])->name('products.customization-options.update');
            Route::delete('products/{product}/customization-options/{option}', [CustomizationOptionController::class, 'destroy'])->name('products.customization-options.destroy');
        });

        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('vouchers', VoucherController::class)->except(['show']);

        Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');
        Route::post('orders/{order}/payment/sync', [OrderController::class, 'syncPayment'])->name('orders.payment.sync');
        Route::patch('orders/{order}/payment', [OrderController::class, 'markAsPaid'])->name('orders.payment.update');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales.index');
        Route::get('reports/products', [ReportController::class, 'products'])->name('reports.products.index');
        Route::get('reports/export/{format}', [ReportController::class, 'export'])->name('reports.export');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('admins', [AdminController::class, 'index'])->name('admins.index');
        Route::post('admins', [AdminController::class, 'store'])->name('admins.store');
        Route::put('admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
        Route::delete('admins/{admin}', [AdminController::class, 'deactivate'])->name('admins.destroy');
    });
});

use App\Http\Controllers\User\AddressController as UserAddressController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\CheckoutController as UserCheckoutController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\PasswordController as UserPasswordController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\WishlistController as UserWishlistController;

/*
|--------------------------------------------------------------------------
| User Dashboard & Authentication Routes
|--------------------------------------------------------------------------
*/

Route::prefix('user')->name('user.')->group(function () {
    // Auth Routes
    Route::middleware('guest:customer')->group(function () {
        Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [UserAuthController::class, 'login'])->name('login.store');
        Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [UserAuthController::class, 'register'])->name('register.store');
    });

    // Public Dashboard / Home (Accessible by guests & customers)
    Route::get('/', [UserProfileController::class, 'index'])->name('dashboard');

    // Wishlist Toggle (Accessible with guest check inside controller)
    Route::post('/wishlist/{product}/toggle', [UserWishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Protected Dashboard Routes (Protected by Sanctum / Customer Auth)
    Route::middleware('auth:sanctum,customer')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

        // Profile update
        Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');

        // Addresses
        Route::get('/addresses', [UserAddressController::class, 'index'])->name('addresses');
        Route::post('/addresses', [UserAddressController::class, 'store'])->name('addresses.store');
        Route::put('/addresses/{address}', [UserAddressController::class, 'update'])->name('addresses.update');
        Route::patch('/addresses/{address}/primary', [UserAddressController::class, 'setPrimary'])->name('addresses.primary');
        Route::delete('/addresses/{address}', [UserAddressController::class, 'destroy'])->name('addresses.destroy');

        // Orders
        Route::get('/orders', [UserOrderController::class, 'index'])->name('orders');

        // Wishlist
        Route::get('/wishlist', [UserWishlistController::class, 'index'])->name('wishlist');
        Route::delete('/wishlist/{product}', [UserWishlistController::class, 'destroy'])->name('wishlist.destroy');

        // Password
        Route::get('/password', [UserPasswordController::class, 'edit'])->name('password');
        Route::put('/password', [UserPasswordController::class, 'update'])->name('password.update');

        // Cart & Checkout
        Route::get('/cart', [UserCheckoutController::class, 'cart'])->name('cart');
        Route::get('/checkout', [UserCheckoutController::class, 'index'])->name('checkout');
        Route::post('/checkout/voucher-preview', [UserCheckoutController::class, 'previewVoucher'])->name('checkout.voucher-preview');
        Route::post('/checkout', [UserCheckoutController::class, 'store'])->name('checkout.store');
    });
});
