<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OpeningHourController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\MenuController;
use App\Http\Controllers\PublicSite\TakeAwayController;
use Illuminate\Support\Facades\Route;

// Public Blade Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/take-away', [TakeAwayController::class, 'index'])->name('take-away');
Route::get('/kontakt', [ContactController::class, 'index'])->name('kontakt');

// Admin Inertia Routes (Session Auth, No API)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Menu management
        Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu.index');
        Route::post('/menu/categories', [AdminMenuController::class, 'storeCategory'])->name('menu.categories.store');
        Route::put('/menu/categories/{category}', [AdminMenuController::class, 'updateCategory'])->name('menu.categories.update');
        Route::delete('/menu/categories/{category}', [AdminMenuController::class, 'destroyCategory'])->name('menu.categories.destroy');
        Route::post('/menu/sections', [AdminMenuController::class, 'storeSection'])->name('menu.sections.store');
        Route::put('/menu/sections/{section}', [AdminMenuController::class, 'updateSection'])->name('menu.sections.update');
        Route::delete('/menu/sections/{section}', [AdminMenuController::class, 'destroySection'])->name('menu.sections.destroy');
        Route::post('/menu/groups', [AdminMenuController::class, 'storeGroup'])->name('menu.groups.store');
        Route::put('/menu/groups/{group}', [AdminMenuController::class, 'updateGroup'])->name('menu.groups.update');
        Route::delete('/menu/groups/{group}', [AdminMenuController::class, 'destroyGroup'])->name('menu.groups.destroy');
        Route::post('/menu/items', [AdminMenuController::class, 'storeItem'])->name('menu.items.store');
        Route::put('/menu/items/{item}', [AdminMenuController::class, 'updateItem'])->name('menu.items.update');
        Route::delete('/menu/items/{item}', [AdminMenuController::class, 'destroyItem'])->name('menu.items.destroy');

        // Gallery management
        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::put('/gallery/{gallery}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');

        // Reviews management
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        // Opening hours
        Route::get('/opening-hours', [OpeningHourController::class, 'index'])->name('hours.index');
        Route::put('/opening-hours', [OpeningHourController::class, 'update'])->name('hours.update');

        // Per-page content management (GreigeStudio style)
        Route::get('/pages/home', [PageController::class, 'home'])->name('pages.home');
        Route::put('/pages/home', [PageController::class, 'updateHome'])->name('pages.home.update');
        Route::get('/pages/menu', [PageController::class, 'menu'])->name('pages.menu');
        Route::put('/pages/menu', [PageController::class, 'updateMenu'])->name('pages.menu.update');
        Route::get('/pages/take-away', [PageController::class, 'takeAway'])->name('pages.take-away');
        Route::put('/pages/take-away', [PageController::class, 'updateTakeAway'])->name('pages.take-away.update');
        Route::get('/pages/kontakt', [PageController::class, 'kontakt'])->name('pages.kontakt');
        Route::put('/pages/kontakt', [PageController::class, 'updateKontakt'])->name('pages.kontakt.update');

        // Site settings & links (Booking, Take Away, Socials, Maps)
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
