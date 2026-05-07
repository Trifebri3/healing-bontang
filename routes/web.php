<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\TravelController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// URL: /packages
Route::get('/packages', [TravelController::class, 'index'])->name('packages.index');

// URL: /packages/explore-mangrove
Route::get('/packages/{slug}', [TravelController::class, 'show'])->name('packages.show');



Route::get('/', function () {
    return view('welcome');
});

Route::view('/eco-tourism', 'pages.eco_tourism')->name('eco.tourism');

/*
|--------------------------------------------------------------------------
| User Dashboard & Profile (Breeze/Jetstream Default)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Prefix: admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {

    // Hero Settings
    Route::get('/hero', [HeroController::class, 'index'])->name('hero.index');
    Route::post('/hero', [HeroController::class, 'store'])->name('hero.store');

    // About Settings


    // Travel Packages & Features (Resource Routes)


});


use App\Http\Controllers\Admin\AboutSettingController;

Route::prefix('admin')->group(function () {
    Route::get('/about', [AboutSettingController::class, 'index'])->name('admin.about.index');
    Route::post('/about/update', [AboutSettingController::class, 'update'])->name('admin.about.update');
});
use App\Http\Controllers\Admin\TravelPackageController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('packages', TravelPackageController::class);
});



use App\Http\Controllers\Admin\FeatureController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Route CRUD Resource untuk Features
    Route::resource('features', FeatureController::class);
});

use App\Http\Controllers\Admin\PostController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', PostController::class);
});


use App\Http\Controllers\TravelPostController;

// Halaman Daftar Artikel
Route::get('/blog', [TravelPostController::class, 'index'])->name('posts.index');

// Halaman Detail Artikel
Route::get('/blog/{slug}', [TravelPostController::class, 'show'])->name('posts.show');


use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\GalleryController as PublicGalleryController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galleries', AdminGalleryController::class);
});

Route::prefix('galeri')->name('galleries.')->group(function () {
    Route::get('/', [PublicGalleryController::class, 'index'])->name('index');
    Route::get('/type/{type}', [PublicGalleryController::class, 'byType'])->name('byType');
    Route::get('/{id}', [PublicGalleryController::class, 'show'])->name('show');
    Route::get('/api/data', [PublicGalleryController::class, 'api'])->name('api');
});
use App\Http\Controllers\Admin\PopularDestinationController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('destinations', PopularDestinationController::class);
});




use App\Http\Controllers\PubPopularDestinationController;

// Route untuk destinasi populer publik
Route::prefix('destinasi')->name('destinations.')->group(function () {
    Route::get('/', [PubPopularDestinationController::class, 'index'])->name('index');
    Route::get('/featured', [PubPopularDestinationController::class, 'featured'])->name('featured');
    Route::get('/api/data', [PubPopularDestinationController::class, 'api'])->name('api');
    Route::get('/{slug}', [PubPopularDestinationController::class, 'show'])->name('show');
});
use App\Http\Controllers\Admin\PromoController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('promos', PromoController::class);
});


use App\Http\Controllers\PublicTestimonialController;

Route::post('/testimonial/submit', [PublicTestimonialController::class, 'store'])->name('testimonial.store');



use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\ClientController;
// Pastikan ada grup admin seperti ini
Route::prefix('admin')->name('admin.')->group(function () {

    // Menggunakan Resource Route (Otomatis mencakup index, create, store, edit, update, destroy)
    Route::resource('ads', AdController::class);
    Route::resource('clients', ClientController::class);

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
