<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PaymentController;
// use App\Http\Controllers\Admin\PaymentGatewayConfigController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\SocialMediaLinkController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\SiteSettingsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\DeliverySettingController;
use App\Http\Controllers\Admin\DeliveryZoneController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\DeliveryRateRuleController;
use App\Http\Controllers\Admin\FreeDeliveryRuleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* require base_path('routes/store.php'); */

Route::get('/login', function () {
    return view('admin.auth.login');
});

Auth::routes();

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    /* Dashboard */
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    /* Categiries */
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/data', [CategoryController::class, 'getCategories'])->name('categories.data');
    Route::post('/admin/categories/update-status', [CategoryController::class, 'updateCategoryStatus'])->name('categories.updateStatus');

    /* Products */
    Route::resource('products', ProductController::class);
    Route::post('products/data', [ProductController::class, 'getProducts'])->name('products.data');
    Route::post('admin/products/updateStatus', [ProductController::class, 'updateStatus'])->name('products.updateStatus');

    /* Brands */
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('admin/brands/getdata', [BrandController::class, 'getData'])->name('brands.getData');
    Route::get('brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('brands', [BrandController::class, 'store'])->name('brands.store');
    Route::delete('brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
    Route::post('brands/update-status', [BrandController::class, 'updateStatus'])->name('brands.updateStatus');


    /* Types */
    Route::get('/types', [TypeController::class, 'index'])->name('types.index');
    Route::get('admin/types/getdata', [TypeController::class, 'getData'])->name('types.getData');
    Route::get('types/{id}/edit', [TypeController::class, 'edit'])->name('types.edit');
    Route::put('types/{type}', [TypeController::class, 'update'])->name('types.update');
    Route::get('types/create', [TypeController::class, 'create'])->name('types.create');
    Route::post('types', [TypeController::class, 'store'])->name('types.store');
    Route::delete('types/{id}', [TypeController::class, 'destroy'])->name('types.destroy');
    Route::post('types/update-status', [TypeController::class, 'updateStatus'])->name('types.updateStatus');

    /*Units*/
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::get('admin/units/getdata', [UnitController::class, 'getData'])->name('units.getData');
    Route::get('units/{id}/edit', [UnitController::class, 'edit'])->name('units.edit');
    Route::put('units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::get('units/create', [UnitController::class, 'create'])->name('units.create');
    Route::post('units', [UnitController::class, 'store'])->name('units.store');
    Route::delete('units/delete/{id}', [UnitController::class, 'destroy'])->name('units.destroy');
    // Route::post('units/update-status', [UnitController::class, 'updateStatus'])->name('units.updateStatus');

    /* change Language */
    Route::post('/change-language', [LanguageController::class, 'changeLanguage'])->name('change.language');

    /* Menus */
    Route::resource('menus', MenuController::class);
    Route::post('menus/data', [MenuController::class, 'getData'])->name('menus.data');
    Route::resource('menus.items', MenuItemController::class)->shallow();
    Route::get('menus-items', [MenuItemController::class, 'index'])->name('menus.item.index');
    Route::post('menus-items/getdata', [MenuItemController::class, 'getData'])->name('menus.item.getData');

    /* Banners */
    Route::resource('banners', BannerController::class);
    Route::post('banners/data', [BannerController::class, 'getData'])->name('banners.data');
    Route::put('/banners/toggle-status/{id}', [BannerController::class, 'toggleStatus'])->name('banners.toggleStatus');
    Route::post('/banners/update-status', [BannerController::class, 'updateStatus'])->name('banners.updateStatus');

    /* Social Media Links */
    Route::resource('social-media-links', SocialMediaLinkController::class);
    Route::post('social-media-links/data', [SocialMediaLinkController::class, 'getData'])->name('social-media-links.data');

    /* Orders */
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('orders/data', [OrderController::class, 'getData'])->name('orders.data');

    /* Product Variants */
    Route::resource('product_variants', ProductVariantController::class);
    Route::post('/product_variants/data', [ProductVariantController::class, 'getData'])->name('product_variants.data');

    /* Customers */
    Route::resource('customers', CustomerController::class);
    Route::get('admin/customers/data', [CustomerController::class, 'getCustomerData'])->name('customers.data');

    /* Reviews */
    Route::get('/reviews/data', [ProductReviewController::class, 'getData'])->name('reviews.data');
    Route::resource('reviews', ProductReviewController::class)->except(['create', 'store']);

    /* Attributes */
    Route::resource('attributes', AttributeController::class);

    /* Attribute Value Management */
    Route::post('attributes/{attribute}/values', [AttributeController::class, 'storeValue'])->name('attributes.values.store');
    Route::delete('values/{value}', [AttributeController::class, 'destroyValue'])->name('values.destroy');
    Route::post('attributes/data', [AttributeController::class, 'getAttributesData'])->name('attributes.data');

    /* Attribute Value Translations Management */
    Route::post('values/{value}/translations', [AttributeController::class, 'storeTranslation'])->name('values.translations.store');
    Route::delete('translations/{translation}', [AttributeController::class, 'destroyTranslation'])->name('translations.destroy');

    /* Vendors */
    Route::get('vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('vendors/data', [VendorController::class, 'getVendorData'])->name('vendors.data');
    Route::delete('vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::get('vendors/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::post('vendors', [VendorController::class, 'store'])->name('vendors.store');

    /* Pages */
    Route::resource('pages', PageController::class);
    Route::post('pages/update-status', [PageController::class, 'updatePageStatus'])->name('pages.updateStatus');
    Route::post('pages/data', [PageController::class, 'data'])->name('pages.data');

    /* payments */
    Route::get('payments/get-data', [PaymentController::class, 'getData'])->name('payments.getData');
    Route::resource('payments', PaymentController::class)->only(['index', 'destroy', 'show']);

    /* Refunds */
    Route::get('refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('refunds/data', [RefundController::class, 'getData'])->name('refunds.getData');
    Route::delete('refunds/{refund}', [RefundController::class, 'destroy'])->name('refunds.destroy');
    Route::get('refunds/{refund}', [RefundController::class, 'show'])->name('refunds.show');

    /* Payment Gateways */
    Route::get('payment-gateways', [PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
    Route::get('payment-gateways/data', [PaymentGatewayController::class, 'getData'])->name('payment-gateways.getData');
    Route::get('payment-gateways/{paymentGateway}/edit', [PaymentGatewayController::class, 'edit'])->name('payment-gateways.edit');
    Route::put('payment-gateways/{paymentGateway}', [PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
    Route::delete('payment-gateways/{paymentGateway}', [PaymentGatewayController::class, 'destroy'])->name('payment-gateways.destroy');

    /* Payment Gateways Configs */
    // Route::get('payment_gateway_configs/getData', [PaymentGatewayConfigController::class, 'getData'])->name('payment_gateway_configs.getData');
    // Route::resource('payment_gateway_configs', PaymentGatewayConfigController::class)->except(['show']);

    /* Profile */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::prefix('delivery-settings')->name('delivery-settings.')->group(function () {
        Route::get('/',[DeliverySettingController::class, 'index'])->name('index');

        Route::put('/',[DeliverySettingController::class, 'update'])->name('update');
    });


// Global Delivery Methods
Route::prefix('delivery-methods')
    ->name('delivery-methods.')
    ->controller(DeliveryMethodController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{deliveryMethod}', 'update')->name('update');
        Route::delete('/{deliveryMethod}', 'destroy')->name('destroy');
    });



    /* Global Delivery Zones */
    Route::prefix('delivery-zones')->name('delivery-zones.')->controller(DeliveryZoneController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{deliveryZone}', 'update')->name('update');
        Route::delete('/{deliveryZone}', 'destroy')->name('destroy');
    });


// Global Delivery Rate Rules
Route::prefix('delivery-rate-rules')
    ->name('delivery-rate-rules.')
    ->controller(DeliveryRateRuleController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{deliveryRateRule}', 'update')->name('update');
        Route::delete('/{deliveryRateRule}', 'destroy')->name('destroy');
    });


    /*
|--------------------------------------------------------------------------
| Global Free Delivery Rules
|--------------------------------------------------------------------------
*/

Route::prefix('free-delivery-rules')
    ->name('free-delivery-rules.')
    ->controller(FreeDeliveryRuleController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{freeDeliveryRule}', 'update')->name('update');
        Route::delete('/{freeDeliveryRule}', 'destroy')->name('destroy');
    });
    
    /* Landing Page */
    Route::prefix('landing-page')->name('landing.page.')->group(function () {
        Route::get('/', [LandingPageController::class, 'index'])->name('index');
        Route::post('/data', [LandingPageController::class, 'data'])->name('data');
        Route::get('/create', [LandingPageController::class, 'create'])->name('create');
        Route::post('/store', [LandingPageController::class, 'store'])->name('store');
        Route::get('/edit/{slug}', [LandingPageController::class, 'edit'])->name('edit');
        Route::put('/update/{slug}', [LandingPageController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [LandingPageController::class, 'destroy'])->name('destroy');

        Route::post('status', [LandingPageController::class, 'status'])->name('updateStatus');
    });
});
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('site-settings', [SiteSettingsController::class, 'index'])->name('site-settings.index');
    Route::get('site-settings/edit', [SiteSettingsController::class, 'edit'])->name('admin.site-settings.edit');
    Route::put('site-settings/update', [SiteSettingsController::class, 'update'])->name('admin.site-settings.update');
});



// Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
// Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
// PayPal success callback
// Route::get('/checkout/paypal/success', [CheckoutController::class, 'paypalSuccess'])
//     ->name('paypal.success');
// // PayPal cancel callback
// Route::get('/checkout/paypal/cancel', [CheckoutController::class, 'paypalCancel'])
//     ->name('paypal.cancel');
