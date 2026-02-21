<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\LandingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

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

// Route::get('/', function () {
//     return view('landing.shop');
// });


Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/contact', [LandingController::class, 'contactPage'])->name('contact');
Route::get('/about', [LandingController::class, 'aboutPage'])->name('about');
Route::get('/shop', [LandingController::class, 'shopPage'])->name('shop');


                     

Route::get('login', [AuthController::class, 'showLogin'])
    ->middleware('admin.guest')
    ->name('admin.login');






Route::post('login', [AuthController::class, 'login'])->name('admin.login.submit');;

Route::middleware('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
       

    Route::prefix('category')->name('category.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('list');
            Route::post('/add-category', [CategoryController::class, 'addCategory'])->name('add');
            Route::get('/edit-category/{id?}', [CategoryController::class, 'EditCategory'])->name('edit');
            Route::post('/update-category/{id}', [CategoryController::class, 'updateCategoryData'])->name('update-category');
            Route::get('/delete-category/{id?}', [CategoryController::class, 'DeleteCategory'])->name('delete');
            Route::get('/status-update/{id?}/{status?}',[CategoryController::class,'StatusUpdate'])->name('status');
            




        });

 Route::prefix('product')->name('product.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('list');
            Route::post('/add-product', [ProductController::class, 'addProduct'])->name('add');
            Route::get('/edit-data/{id?}', [ProductController::class, 'EditProduct'])->name('edit');
            Route::post('/update-product/{id}', [ProductController::class, 'updateProductData'])->name('update-product');
            Route::get('/delete-product/{id?}', [ProductController::class, 'DeleteProduct'])->name('delete');
            Route::get('/status-update/{id?}/{status?}',[ProductController::class,'StatusUpdate'])->name('status');




        });



});

