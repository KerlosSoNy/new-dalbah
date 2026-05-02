<?php

use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('home');
})->name('home');

// Route::get('/categories', function () {
//     return Inertia::render('categories/categories');
// })->name('categories');

// Route::get('/categories/{id}', function () {
//     return Inertia::render('products/products');
// })->name('categories-one');

// Route::get('/about-us', function () {
//     return Inertia::render('aboutus/aboutus');
// })->name('categories');

// Route::get('/about-factory', function () {
//     return Inertia::render('aboutFactory/aboutFactory');
// })->name('aboutFactory');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::get('/', [WebsiteController::class, 'indexHomePage'])->name('home');
Route::get('/change-language/{locale}', [WebsiteController::class, 'changeLanguage'])->name('change.language');

/**
 * ------------------------------------------------------------
 * Articles - Routes (Count: 3) - Auth: No
 * ------------------------------------------------------------
 */
// Route::prefix('articles')->group(function () {
//     Route::get('/', [WebsiteController::class, 'indexArticlesPage'])->name('articles.show');
//     Route::get('/category/{slug}', [WebsiteController::class, 'indexArticlesByCategory'])->name('articles.show.category');
//     Route::get('/{slug}', [WebsiteController::class, 'indexArticleBySlug'])->name('articles.show.one');
// });

/**
 * ------------------------------------------------------------
 * Contact Us - Routes (Count: 2) - Auth: No
 * ------------------------------------------------------------
 */
Route::prefix('contact-us')->group(function () {
    Route::get('/', [WebsiteController::class, 'indexContactPage'])->name('contactus.show');
    Route::post('/', [WebsiteController::class, 'storeContactRequest'])->name('contactus.store');
});

/**
 * ------------------------------------------------------------
 * FAQ - Routes (Count: 1) - Auth: No
 * ------------------------------------------------------------
 */
Route::prefix('faq')->group(function () {
    Route::get('/', [WebsiteController::class, 'indexFaqsPage'])->name('faq.show');
});

/**
 * ------------------------------------------------------------
 * Gallery - Routes (Count: 2) - Auth: No
 * ------------------------------------------------------------
 */
// Route::prefix('gallery')->group(function () {
//     Route::get('/', [WebsiteController::class, 'indexGalleries'])->name('gallery.show');
//     Route::get('/{slug}', [WebsiteController::class, 'indexGalleriesByCategory'])->name('gallery.show.category');
// });

/**
 * ------------------------------------------------------------
 * Services - Routes (Count: 2) - Auth: No
 * ------------------------------------------------------------
 */
Route::prefix('services')->group(function () {
    Route::get('/{slug}', [WebsiteController::class, 'indexOurServiceBySlug'])->name('services.show.one');
});

/**
 * ------------------------------------------------------------
 * Categories - Routes (Count: 2) - Auth: No
 * ------------------------------------------------------------
 */
Route::prefix('categories')->group(function () {
    Route::get('/', [WebsiteController::class, 'indexCategoriesPage'])->name('categories.show');
    Route::get('/{slug}', [WebsiteController::class, 'indexCategoriesBySlug'])->name('categories.show.one');
});

/**
 * ------------------------------------------------------------
 * About Us - Routes (Count: 1) - Auth: No
 * ------------------------------------------------------------
 */
Route::get('/about-us', [WebsiteController::class, 'indexAboutUsPage'])->name('aboutus.show');

/**
 * ------------------------------------------------------------
 * About Factory - Routes (Count: 1) - Auth: No
 * ------------------------------------------------------------
 */
Route::get('/about-factory', [WebsiteController::class, 'indexAboutFactoryPage'])->name('aboutFactory.show');

/**
 * ------------------------------------------------------------
 * Manufacturing Stage Galleries - Routes (Count: 1) - Auth: No
 * ------------------------------------------------------------
 */
Route::get('/about-factory/{slug}', [WebsiteController::class, 'indexManufacturingStageGalleriesPage'])->name('aboutFactory.show.stage');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
