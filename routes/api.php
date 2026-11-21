<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\SocialMediaLinkController;
use App\Http\Controllers\Api\ModelsController;
use App\Http\Controllers\Api\ModelDetailsController;
use App\Http\Controllers\Api\SpareController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('customer')->group(function () {

    Route::post('check-user', [CustomerAuthController::class, 'checkUser']);
    Route::post('login', [CustomerAuthController::class, 'login']);
    Route::get('story', [CustomerAuthController::class, 'getStory']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('profile', [CustomerAuthController::class, 'register']);


        Route::get('profile', [CustomerAuthController::class, 'profile']);
        Route::post('story', [CustomerAuthController::class, 'createStory']);
        Route::post('review', [CustomerAuthController::class, 'createReview']);

        Route::post('cart', [OrderController::class, 'cart']);
        Route::get('cart', [OrderController::class, 'getCart']);
        Route::get('cart/delete/{id}', [OrderController::class, 'deleteCart']);

        Route::post('order', [OrderController::class, 'createOrder']);
        Route::get('order', [OrderController::class, 'index']);
        Route::post('paymentStatus', [OrderController::class, 'handlePaymentCallback']);


        Route::post('logout', [CustomerAuthController::class, 'logout']);
    });
});
// Route::middleware('auth:sanctum')->group(
//     function () {

Route::get('/products', [ProductController::class, 'index']);
//     }
// );
Route::get('orderstatus', [HomeController::class, 'orderstatus']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/course', [HomeController::class, 'course']);
Route::get('/courseName', [HomeController::class, 'courseName']);
Route::get('/video', [HomeController::class, 'video']);
Route::get('/review', [HomeController::class, 'review']);
Route::get('/livebanner', [HomeController::class, 'livebanner']);
Route::post('/course', [HomeController::class, 'addStudent']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/models', [ModelsController::class, 'index']);
Route::get('/model-details', [ModelDetailsController::class, 'index']);
Route::get('/spare/{id}', [SpareController::class, 'index']);
Route::get('/store', [HomeController::class, 'store']);


Route::get('/banners', [BannerController::class, 'index']);
Route::get('/social-media-links', [SocialMediaLinkController::class, 'index']);
