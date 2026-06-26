<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\User\TwoFactorController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Admin\AdminTwoFactorController;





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

//Ruta principala

Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');


Auth::routes();

//Rute pentru partea de user

Route::get('/category/{slug}', [App\Http\Controllers\User\ProductController::class, 'categoryProducts'])->name('products.byCategory');
Route::get('/product/{slug}', [App\Http\Controllers\User\ProductController::class, 'show'])->name('product.show');
Route::get('/search', [App\Http\Controllers\User\SearchController::class, 'index'])->name('search');
Route::get('/brands', [App\Http\Controllers\User\BrandController::class, 'index'])->name('brands.index');
Route::get('/brand/{slug}', [App\Http\Controllers\User\BrandController::class, 'show'])->name('brands.show');

//pentru favorite
Route::post('/favorite-toggle', [App\Http\Controllers\User\FavoriteController::class, 'toggle'])->middleware('auth')->name('favorite.toggle');

//pentru review
Route::middleware(['auth'])->prefix('recenzii')->name('reviews.')->group(function () {
  Route::post('/', [App\Http\Controllers\User\ReviewController::class, 'store'])->name('store');
  Route::get('{review}/edit', [App\Http\Controllers\User\ReviewController::class, 'edit'])->name('edit');
  Route::put('{review}', [App\Http\Controllers\User\ReviewController::class, 'update'])->name('update');
  Route::delete('{review}', [App\Http\Controllers\User\ReviewController::class, 'destroy'])->name('destroy');
});



//pentru cos
Route::middleware(['auth'])->group(function () {
Route::get('/cart', [App\Http\Controllers\User\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [App\Http\Controllers\User\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{item}', [App\Http\Controllers\User\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/apply-discount', [App\Http\Controllers\User\CartController::class, 'applyDiscount'])->name('cart.discount');
Route::delete('/cart/remove/{item}', [App\Http\Controllers\User\CartController::class, 'remove'])->name('cart.remove');
});

//pentru plata
Route::middleware(['auth'])->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [App\Http\Controllers\User\CheckoutController::class, 'index'])->name('index');
    Route::post('/place-order', [App\Http\Controllers\User\CheckoutController::class, 'placeOrder'])->name('placeOrder');
    Route::get('/card', [App\Http\Controllers\User\CheckoutController::class, 'payWithCard'])->name('card');
    Route::post('/card/process' , [App\Http\Controllers\User\CheckoutController::class, 'processCardPayment'])->name('card.process');
    Route::get('/thank_you', [App\Http\Controllers\User\CheckoutController::class, 'thankYou'])->name('thankYou');
});




//pentru profil
Route::middleware(['auth'])->prefix('profil')->name('profil.')->group(function () {
  Route::get('/', [App\Http\Controllers\User\ProfileController::class, 'show'])->name('show');                     
  Route::get('/date-personale', [App\Http\Controllers\User\ProfileController::class, 'showPersonalData'])->name('personal'); 
  Route::put('/update', [App\Http\Controllers\User\ProfileController::class, 'update'])->name('update');           

  Route::get('/schimba-parola', [App\Http\Controllers\User\ProfileController::class, 'showPasswordForm'])->name('password.form');  
  Route::put('/schimba-parola', [App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('password.update');   
  
  // Favorite
  Route::get('/favorite', [App\Http\Controllers\User\ProfileController::class, 'showFavorites'])->name('favorite');

  // Reviews
  Route::get('/recenzii', [App\Http\Controllers\User\ProfileController::class, 'showReviews'])->name('reviews');

  //COmenzi
  Route::get('/comenzile-mele', [App\Http\Controllers\User\OrderController::class, 'index'])->name('orders');

  // 2FA
    Route::get('/securitate', [TwoFactorController::class, 'index'])->name('security');

    Route::post('/securitate/enable', [TwoFactorController::class, 'enable'])->name('security.enable');

    Route::post('/securitate/confirm', [TwoFactorController::class, 'confirm'])->name('security.confirm');

    Route::post('/securitate/disable', [TwoFactorController::class, 'disable'])->name('security.disable');
});

//2FA
Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('2fa.challenge');

Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])->name('2fa.challenge.store');


Route::get('/termeni-si-conditii', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/politica-confidentialitate', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/cookies', [PageController::class, 'cookies'])->name('pages.cookies');
Route::get('/drepturile-utilizatorului', [PageController::class, 'rights'])->name('pages.rights');







//Rute pentru admin
Route::middleware(['auth', 'is_admin'])->group(function () {
    //pentru dashboard
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    //pentru categorii
    Route::get('/admin/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('admin.categories.create');
    Route::get('/admin/categories/{id}/children', [App\Http\Controllers\Admin\CategoryController::class, 'getChildren']);
    Route::post('/admin/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{id}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    //pentru branduri
    Route::get('/admin/brands', [App\Http\Controllers\Admin\BrandController::class, 'index'])->name('admin.brands.index');
    Route::get('/admin/brands/create', [App\Http\Controllers\Admin\BrandController::class, 'create'])->name('admin.brands.create');
    Route::post('/admin/brands', [App\Http\Controllers\Admin\BrandController::class, 'store'])->name('admin.brands.store');
    Route::get('/admin/brands/{id}/edit', [App\Http\Controllers\Admin\BrandController::class, 'edit'])->name('admin.brands.edit');
    Route::put('/admin/brands/{id}', [App\Http\Controllers\Admin\BrandController::class, 'update'])->name('admin.brands.update');
    Route::delete('/admin/brands/{id}', [App\Http\Controllers\Admin\BrandController::class, 'destroy'])->name('admin.brands.destroy');

    //pentru produse
    Route::get('/admin/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{id}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::post('/admin/products/{product}/variants', [App\Http\Controllers\Admin\ProductController::class, 'storeVariant'])->name('admin.products.variants.store');
    Route::delete('/admin/products/variants/{variant}', [App\Http\Controllers\Admin\ProductController::class, 'destroyVariant'])->name('admin.products.variants.destroy');
    Route::patch('/admin/products/variants/{variant}', [\App\Http\Controllers\Admin\ProductController::class, 'updateVariant'])->name('admin.products.variants.update');

    //pentru cod de reducere
    Route::get('/admin/discount-codes', [App\Http\Controllers\Admin\DiscountCodeController::class, 'index'])->name('admin.discount_codes.index');
    Route::get('/admin/discount-codes/create', [App\Http\Controllers\Admin\DiscountCodeController::class, 'create'])->name('admin.discount_codes.create');
    Route::post('/admin/discount-codes', [App\Http\Controllers\Admin\DiscountCodeController::class, 'store'])->name('admin.discount_codes.store');
    Route::get('/admin/discount-codes/{id}/edit', [App\Http\Controllers\Admin\DiscountCodeController::class, 'edit'])->name('admin.discount_codes.edit');
    Route::put('/admin/discount-codes/{id}', [App\Http\Controllers\Admin\DiscountCodeController::class, 'update'])->name('admin.discount_codes.update');
    Route::delete('/admin/discount-codes/{id}', [App\Http\Controllers\Admin\DiscountCodeController::class, 'destroy'])->name('admin.discount_codes.destroy');

    //pentru slider
    Route::get('/admin/sliders', [App\Http\Controllers\Admin\SliderController::class, 'index'])->name('admin.sliders.index');
    Route::get('/admin/sliders/create', [App\Http\Controllers\Admin\SliderController::class, 'create'])->name('admin.sliders.create');
    Route::post('/admin/sliders', [App\Http\Controllers\Admin\SliderController::class, 'store'])->name('admin.sliders.store');
    Route::get('/admin/sliders/{id}/edit', [App\Http\Controllers\Admin\SliderController::class, 'edit'])->name('admin.sliders.edit');
    Route::put('/admin/sliders/{id}', [App\Http\Controllers\Admin\SliderController::class, 'update'])->name('admin.sliders.update');
    Route::delete('/admin/sliders/{id}', [App\Http\Controllers\Admin\SliderController::class, 'destroy'])->name('admin.sliders.destroy');
        //pentru a sterge imagine individuala
    Route::delete('/admin/slider-images/{id}', [App\Http\Controllers\Admin\SliderController::class, 'deleteImage'])->name('admin.slider-images.destroy');

    //pentru comenzi
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
    //pentru administare conturi
    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
    
    //2FA
    Route::get('/admin/securitate', [AdminTwoFactorController::class, 'index'])->name('admin.security');
    Route::post('/admin/securitate/enable', [AdminTwoFactorController::class, 'enable'])->name('admin.security.enable');
    Route::post('/admin/securitate/confirm', [AdminTwoFactorController::class, 'confirm'])->name('admin.security.confirm');
    Route::post('/admin/securitate/disable', [AdminTwoFactorController::class, 'disable'])->name('admin.security.disable');

  });