<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactVerificationController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicWebsiteController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WebsiteSectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/sites/{slug}', [PublicWebsiteController::class, 'show'])->name('public.website.show');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/published', [PublicationController::class, 'index'])->name('published.index');

    Route::get('/settings', [AuthController::class, 'settings'])->name('settings');
    Route::put('/settings', [AuthController::class, 'updateSettings'])->name('settings.update');

    // Businesses
    Route::resource('businesses', BusinessController::class);

    // Sources Management
    Route::prefix('businesses/{business}/sources')->name('businesses.sources.')->group(function () {
        Route::get('/', [SourceController::class, 'index'])->name('index');
        Route::post('/files', [SourceController::class, 'uploadFiles'])->name('uploadFiles');
        Route::post('/url', [SourceController::class, 'addUrl'])->name('addUrl');
        Route::post('/manual', [SourceController::class, 'addManualText'])->name('addManualText');
        Route::post('/{source}/reprocess', [SourceController::class, 'reprocess'])->name('reprocess');
        Route::delete('/{source}', [SourceController::class, 'destroy'])->name('destroy');
    });

    // Fact Verification & Conflict Resolution
    Route::prefix('businesses/{business}/facts')->name('businesses.facts.')->group(function () {
        Route::get('/', [FactVerificationController::class, 'index'])->name('index');
        Route::post('/', [FactVerificationController::class, 'store'])->name('store');
        Route::put('/{fact}', [FactVerificationController::class, 'update'])->name('update');
        Route::post('/{fact}/verify', [FactVerificationController::class, 'verify'])->name('verify');
        Route::delete('/{fact}', [FactVerificationController::class, 'destroy'])->name('destroy');

        Route::get('/conflicts', [FactVerificationController::class, 'conflicts'])->name('conflicts');
        Route::post('/conflicts/resolve', [FactVerificationController::class, 'resolveConflict'])->name('resolveConflict');
    });

    // Website Generation & Editor
    Route::prefix('businesses/{business}/website')->name('businesses.website.')->group(function () {
        Route::get('/generate', [WebsiteController::class, 'generateView'])->name('generateView');
        Route::post('/generate', [WebsiteController::class, 'generate'])->name('generate')->middleware('throttle:10,1');
        Route::get('/editor', [WebsiteController::class, 'editor'])->name('editor');
        Route::get('/preview', [WebsiteController::class, 'preview'])->name('preview');
        Route::post('/theme', [WebsiteController::class, 'updateTheme'])->name('updateTheme');

        // Sections
        Route::put('/sections/{section}', [WebsiteSectionController::class, 'update'])->name('sections.update');
        Route::post('/sections/{section}/toggle', [WebsiteSectionController::class, 'toggleVisibility'])->name('sections.toggle');
        Route::post('/sections/reorder', [WebsiteSectionController::class, 'reorder'])->name('sections.reorder');
        Route::post('/sections/{section}/regenerate', [WebsiteSectionController::class, 'regenerate'])->name('sections.regenerate')->middleware('throttle:10,1');

        // Publishing
        Route::post('/publish', [PublicationController::class, 'publish'])->name('publish');
        Route::post('/unpublish', [PublicationController::class, 'unpublish'])->name('unpublish');
    });
});
