<?php

use App\Http\Livewire\FavComponent;
use App\Http\Livewire\CartComponent;
use App\Http\Livewire\HomeComponent;
use App\Http\Livewire\ShopComponent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\ContactComponent;
use App\Http\Livewire\ProfileComponent;
use App\Http\Controllers\PageController;
use App\Http\Livewire\CheckoutComponent;
use App\Http\Livewire\UserOrderComponent;
use App\Http\Livewire\UserProfileComponent;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Livewire\UserEditProfileComponent;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Livewire\UserOrderDetailsComponent;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Livewire\UserOrderTrackingComponent;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\Sub_CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
    //     return view ('front/index');
    // });
    Auth::routes(['verify' => true]);
Route::get('/shop',ShopComponent::class)->name('shop');
Route::get('/product/{slug}',ProfileComponent::class)->name('profile');
Route::get('cart',CartComponent::class)->name('cart');
Route::get('fav',FavComponent::class)->name('fav');
Route::get('/',HomeComponent::class)->name('home');

Route::middleware(['auth','verified'])->group(function () {
    Route::get('checkout',CheckoutComponent::class)->name('checkout');
    Route::get('/contact',ContactComponent::class)->name('contact');
    Route::get('/user/orders',UserOrderComponent::class)->name('user.orders');
    Route::get('/user/orders/{order_id}',UserOrderDetailsComponent::class)->name('user.orderdetails');
    Route::get('/user/ordertracking',UserOrderTrackingComponent::class)->name('user.ordertracking');
    Route::get('/user/profile',UserProfileComponent::class)->name('user.profile');
    Route::get('/user/profile/edit',UserEditProfileComponent::class)->name('user.editprofile');
});

Route::prefix('dashboard')->name('dashboard.')->middleware('auth','isAdmin','verified')->group(function () {
    Route::get('/index',[DashboardController::class,'index'])->name('index');
    Route::resource('category',CategoryController::class);
    Route::resource('sub_category',Sub_CategoryController::class);
    Route::resource('product',ProductController::class);
    Route::resource('user',UserController::class);
    Route::resource('coupon',CouponController::class);
    Route::resource('contact',ContactController::class)->only('index','destroy');
    Route::get('/section/{id}', [ProductController::class,'getsub_categories'])->name('section');
    Route::get('/sub_section/{id}', [ProductController::class,'getsize'])->name('size');
    Route::resource('/orders',OrderController::class)->except('create','store');
});



// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/{page}', [PageController::class,'index']);
