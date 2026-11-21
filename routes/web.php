<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\StoriesController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ModelController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\LiveBannerController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\SocialMediaLinkController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\SiteSettingsController;
use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;
use App\Http\Controllers\Admin\SpareController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\CustomerStoryController;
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

Route::get('/home', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.auth.login');
});

Auth::routes();




Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    /* Dashboard */
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');


    /* Dashboard */
    Route::get('/import', [App\Http\Controllers\HomeController::class, 'import'])->name('import');
    /* FileManager */
    Route::get('/gallery', [App\Http\Controllers\HomeController::class, 'gallery'])->name('gallery');
    Route::get('/galleryExport', [App\Http\Controllers\HomeController::class, 'galleryExport'])->name('galleryExport');


    /* Categiries */
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/data', [CategoryController::class, 'getCategories'])->name('categories.data');
    Route::post('/admin/categories/update-status', [CategoryController::class, 'updateCategoryStatus'])->name('categories.updateStatus');
    Route::delete('categories', [CategoryController::class, 'destroyall'])->name('categories.destroyall');

    /* Products */
    Route::resource('products', ProductController::class);
    Route::post('products/data', [ProductController::class, 'getProducts'])->name('products.data');
    Route::post('admin/products/updateStatus', [ProductController::class, 'updateStatus'])->name('products.updateStatus');
    Route::post('admin/products/import', [ProductController::class, 'import'])->name('products.import');
    Route::delete('products', [ProductController::class, 'destroyall'])->name('products.destroyall');

    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');



    /* Brands */
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('admin/brands/getdata', [BrandController::class, 'getData'])->name('brands.getData');
    Route::get('brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('brands', [BrandController::class, 'store'])->name('brands.store');
    Route::delete('brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
    Route::post('brands/update-status', [BrandController::class, 'updateStatus'])->name('brands.updateStatus');
    Route::get('admin/brands/getbrand/{id}', [BrandController::class, 'getbrand'])->name('brands.getbrand');
    Route::delete('brands', [BrandController::class, 'destroyall'])->name('brands.destroyall');


    /* Model */
    Route::get('/models', [ModelController::class, 'index'])->name('models.index');
    Route::get('admin/models/getdata', [ModelController::class, 'getData'])->name('models.getData');
    Route::get('models/{id}/edit', [ModelController::class, 'edit'])->name('models.edit');
    Route::put('models/{models}', [ModelController::class, 'update'])->name('models.update');
    Route::get('models/create', [ModelController::class, 'create'])->name('models.create');
    Route::post('models', [ModelController::class, 'store'])->name('models.store');
    Route::delete('models/{id}', [ModelController::class, 'destroy'])->name('models.destroy');
    Route::post('models/update-status', [ModelController::class, 'updateStatus'])->name('models.updateStatus');
    Route::get('admin/models/getmodels', [ModelController::class, 'getmodels'])->name('models.getmodels');
    Route::post('models/import', [ModelController::class, 'import'])->name('models.import');
    Route::get('models/export', [ModelController::class, 'export'])->name('models.export');
    Route::delete('models', [ModelController::class, 'destroyall'])->name('models.destroyall');


    /* spare */
    Route::get('/spare', [SpareController::class, 'index'])->name('spare.index');
    Route::get('admin/spare/getdata', [SpareController::class, 'getData'])->name('spare.getData');
    Route::get('spare/{id}/edit', [SpareController::class, 'edit'])->name('spare.edit');
    Route::put('spare/{spare}', [SpareController::class, 'update'])->name('spare.update');
    Route::get('spare/create', [SpareController::class, 'create'])->name('spare.create');
    Route::post('spare', [SpareController::class, 'store'])->name('spare.store');
    Route::delete('spare/{id}', [SpareController::class, 'destroy'])->name('spare.destroy');
    Route::post('spare/update-status', [SpareController::class, 'updateStatus'])->name('spare.updateStatus');
    Route::delete('spare', [SpareController::class, 'destroyall'])->name('spare.destroyall');


    /* store */
    Route::get('/store', [StoreController::class, 'index'])->name('store.index');
    Route::get('admin/store/getdata', [StoreController::class, 'getData'])->name('store.getData');
    Route::get('store/{id}/edit', [StoreController::class, 'edit'])->name('store.edit');
    Route::put('store/{store}', [StoreController::class, 'update'])->name('store.update');
    Route::get('store/create', [StoreController::class, 'create'])->name('store.create');
    Route::post('store', [StoreController::class, 'store'])->name('store.store');
    Route::delete('store/{id}', [StoreController::class, 'destroy'])->name('store.destroy');
    Route::post('store/update-status', [StoreController::class, 'updateStatus'])->name('store.updateStatus');



    /* Course */
    // Route::resource('course', CourseController::class);
    // Route::post('course/data', [CourseController::class, 'getData'])->name('course.data');
    // Route::put('/course/toggle-status/{id}', [CourseController::class, 'toggleStatus'])->name('course.toggleStatus');
    // Route::post('/course/update-status', [CourseController::class, 'updateStatus'])->name('course.updateStatus');


    Route::get('/course', [CourseController::class, 'index'])->name('course.index');
    Route::get('admin/course/getdata', [CourseController::class, 'getData'])->name('course.getData');
    Route::get('course/{id}/edit', [CourseController::class, 'edit'])->name('course.edit');
    Route::put('course/{course}', [CourseController::class, 'update'])->name('course.update');
    Route::get('course/create', [CourseController::class, 'create'])->name('course.create');
    Route::post('course', [CourseController::class, 'store'])->name('course.store');
    Route::delete('course/{id}', [CourseController::class, 'destroy'])->name('course.destroy');
    Route::post('course/update-status', [CourseController::class, 'updateStatus'])->name('course.updateStatus');


    /* faq */
    Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
    Route::get('admin/faq/getdata', [FaqController::class, 'getData'])->name('faq.getData');
    Route::get('faq/{id}/edit', [FaqController::class, 'edit'])->name('faq.edit');
    Route::put('faq/{faq}', [FaqController::class, 'update'])->name('faq.update');
    Route::get('faq/create', [FaqController::class, 'create'])->name('faq.create');
    Route::post('faq', [FaqController::class, 'store'])->name('faq.store');
    Route::delete('faq/{id}', [FaqController::class, 'destroy'])->name('faq.destroy');
    Route::post('faq/update-status', [FaqController::class, 'updateStatus'])->name('faq.updateStatus');



    /* student */
    Route::get('/student', [StudentController::class, 'index'])->name('student.index');
    Route::get('admin/student/getdata', [StudentController::class, 'getData'])->name('student.getData');
    Route::get('student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
    Route::put('student/{faq}', [StudentController::class, 'update'])->name('student.update');
    Route::get('student/create', [StudentController::class, 'create'])->name('student.create');
    Route::post('student', [StudentController::class, 'store'])->name('student.store');
    Route::delete('student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    Route::post('student/update-status', [StudentController::class, 'updateStatus'])->name('student.updateStatus');



    /* livebanner */
    Route::get('/livebanner', [LiveBannerController::class, 'index'])->name('livebanner.index');
    Route::get('admin/livebanner/getdata', [LiveBannerController::class, 'getData'])->name('livebanner.getData');
    Route::get('livebanner/{id}/edit', [LiveBannerController::class, 'edit'])->name('livebanner.edit');
    Route::put('livebanner/{livebanner}', [LiveBannerController::class, 'update'])->name('livebanner.update');
    Route::get('livebanner/create', [LiveBannerController::class, 'create'])->name('livebanner.create');
    Route::post('livebanner', [LiveBannerController::class, 'store'])->name('livebanner.store');
    Route::delete('livebanner/{id}', [LiveBannerController::class, 'destroy'])->name('livebanner.destroy');
    Route::post('livebanner/update-status', [LiveBannerController::class, 'updateStatus'])->name('livebanner.updateStatus');
    Route::delete('livebanner', [LiveBannerController::class, 'destroyall'])->name('livebanner.destroyall');

    /* video */
    Route::get('/video', [VideoController::class, 'index'])->name('video.index');
    Route::get('admin/video/getdata', [VideoController::class, 'getData'])->name('video.getData');
    Route::get('video/{id}/edit', [VideoController::class, 'edit'])->name('video.edit');
    Route::put('video/{video}', [VideoController::class, 'update'])->name('video.update');
    Route::get('video/create', [VideoController::class, 'create'])->name('video.create');
    Route::post('video', [VideoController::class, 'store'])->name('video.store');
    Route::post('video/import', [VideoController::class, 'import'])->name('video.import');
    Route::delete('video', [VideoController::class, 'destroyall'])->name('video.destroyall');
    Route::delete('video/{id}', [VideoController::class, 'destroy'])->name('video.destroy');
    Route::post('video/update-status', [VideoController::class, 'updateStatus'])->name('video.updateStatus');


    /* review */
    Route::get('/review', [ReviewController::class, 'index'])->name('review.index');
    Route::get('admin/review/getdata', [ReviewController::class, 'getData'])->name('review.getData');
    Route::get('review/{id}/edit', [ReviewController::class, 'edit'])->name('review.edit');
    Route::put('review/{review}', [ReviewController::class, 'update'])->name('review.update');
    Route::get('review/create', [ReviewController::class, 'create'])->name('review.create');
    Route::post('review', [ReviewController::class, 'store'])->name('review.store');
    Route::post('review/import', [ReviewController::class, 'import'])->name('review.import');
    Route::delete('review/{id}', [ReviewController::class, 'destroy'])->name('review.destroy');
    Route::post('review/update-status', [ReviewController::class, 'updateStatus'])->name('review.updateStatus');
    Route::delete('review', [ReviewController::class, 'destroyall'])->name('review.destroyall');


    /* customerstory */
    Route::get('/customerstory', [CustomerStoryController::class, 'index'])->name('customerstory.index');
    Route::get('admin/customerstory/getdata', [CustomerStoryController::class, 'getData'])->name('customerstory.getData');
    Route::get('customerstory/{id}/edit', [CustomerStoryController::class, 'edit'])->name('customerstory.edit');
    Route::put('customerstory/{customerstory}', [CustomerStoryController::class, 'update'])->name('customerstory.update');
    Route::get('customerstory/create', [CustomerStoryController::class, 'create'])->name('customerstory.create');
    Route::post('customerstory', [CustomerStoryController::class, 'store'])->name('customerstory.store');
    Route::delete('customerstory/{id}', [CustomerStoryController::class, 'destroy'])->name('customerstory.destroy');
    Route::delete('customerstory', [CustomerStoryController::class, 'destroyall'])->name('customerstory.destroyall');
    Route::post('customerstory/update-status', [CustomerStoryController::class, 'updateStatus'])->name('customerstory.updateStatus');
    Route::post('customerstory/import', [CustomerStoryController::class, 'import'])->name('customerstory.import');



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
    Route::delete('banners', [BannerController::class, 'destroyall'])->name('banners.destroyall');



    /* Blog */
    Route::resource('blog', BlogController::class);
    Route::post('blog/data', [BlogController::class, 'getData'])->name('blog.data');
    Route::put('/blog/toggle-status/{id}', [BlogController::class, 'toggleStatus'])->name('blog.toggleStatus');
    Route::post('/blog/updateStatus', [BlogController::class, 'updateStatus'])->name('blog.updateStatus');
    Route::delete('blog', [BlogController::class, 'destroyall'])->name('blog.destroyall');



    /* stories */
    Route::resource('stories', StoriesController::class);
    Route::post('stories/data', [StoriesController::class, 'getData'])->name('stories.data');
    Route::put('/stories/toggle-status/{id}', [StoriesController::class, 'toggleStatus'])->name('stories.toggleStatus');
    Route::post('/stories/update-status', [StoriesController::class, 'updateStatus'])->name('stories.updateStatus');


    /* Social Media Links */
    Route::resource('social-media-links', SocialMediaLinkController::class);
    Route::post('social-media-links/data', [SocialMediaLinkController::class, 'getData'])->name('social-media-links.data');

    /* Orders */
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');

    Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('orders/data', [OrderController::class, 'getData'])->name('orders.data');
    Route::post('orders/getVariants', [OrderController::class, 'getVariants'])->name('orders.getVariants');
    Route::get('orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('orders/{orders}}', [OrderController::class, 'update'])->name('orders.update');
    Route::post('orders/updateStatus', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('orders/checkorders', [OrderController::class, 'checkNewOrders'])->name('orders.checkorders');



    /* Product Variants */
    Route::resource('product_variants', ProductVariantController::class);
    Route::post('/product_variants/data', [ProductVariantController::class, 'getData'])->name('product_variants.data');

    /* Customers */
    Route::resource('customers', CustomerController::class);
    Route::get('admin/customers/data', [CustomerController::class, 'getCustomerData'])->name('customers.data');
    Route::get('admin/customers/stories', [CustomerController::class, 'getCustomerStory'])->name('customers.stories');
    Route::get('admin/customers/getstory', [CustomerController::class, 'getstory'])->name('customers.getstory');
    Route::post('admin/customers/updateStorieStatus', [CustomerController::class, 'updateStorieStatus'])->name('customers.updateStorieStatus');

    Route::get('admin/customers/destroystory', [CustomerController::class, 'destroystory'])->name('customers.destroystory');
    //  Route::post('admin/customers/updateStorieStatus', [CustomerController::class, 'updateStorieStatus'])->name('customers.updateStorieStatus');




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
    Route::delete('vendors', [VendorController::class, 'destroyall'])->name('vendors.destroyall');
    Route::get('vendors/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::get('vendors/{id}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::put('vendors/{vendors}', [VendorController::class, 'update'])->name('vendors.update');
    Route::post('vendors', [VendorController::class, 'store'])->name('vendors.store');

    /* Delivery Persons */
    Route::resource('delivery-persons', \App\Http\Controllers\Admin\DeliveryPersonController::class)->except(['show']);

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
    // Route::get('payment-gateways', [PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
    // Route::get('payment-gateways/data', [PaymentGatewayController::class, 'getData'])->name('payment-gateways.getData');
    // Route::get('payment-gateways/{paymentGateway}/edit', [PaymentGatewayController::class, 'edit'])->name('payment-gateways.edit');
    // Route::put('payment-gateways/{paymentGateway}', [PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
    // Route::delete('payment-gateways/{paymentGateway}', [PaymentGatewayController::class, 'destroy'])->name('payment-gateways.destroy');

    /* Payment Gateways Configs */
    // Route::get('payment_gateway_configs/getData', [PaymentGatewayConfigController::class, 'getData'])->name('payment_gateway_configs.getData');
    // Route::resource('payment_gateway_configs', PaymentGatewayConfigController::class)->except(['show']);

});
Route::post('site-settings/update', [SiteSettingsController::class, 'update'])->name('admin.site-settings.update');

Route::get('site-settings', [SiteSettingsController::class, 'index'])->name('site-settings.index');
Route::get('site-settings/edit', [SiteSettingsController::class, 'edit'])->name('admin.site-settings.edit');
// Route::put('site-settings/update', [SiteSettingsController::class, 'update'])->name('admin.site-settings.update');

// Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
// Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
// // PayPal success callback
// Route::get('/checkout/paypal/success', [CheckoutController::class, 'paypalSuccess'])
//     ->name('paypal.success');
// // PayPal cancel callback
// Route::get('/checkout/paypal/cancel', [CheckoutController::class, 'paypalCancel'])
//     ->name('paypal.cancel');

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    Lfm::routes();
});

Route::middleware('auth')->group(function () {
    Route::get('/delivery/dashboard', [\App\Http\Controllers\DeliveryPersonController::class, 'dashboard'])->name('delivery.dashboard');
});
