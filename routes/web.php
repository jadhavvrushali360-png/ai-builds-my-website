<?php
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'create'])->name('sites.create');
Route::post('/sites', [SiteController::class, 'store'])->name('sites.store');
Route::get('/sites/{site}/review', [SiteController::class, 'review'])->name('sites.review');
Route::post('/sites/{site}/resolve', [SiteController::class, 'resolve'])->name('sites.resolve');
Route::get('/sites/{site}/edit', [SiteController::class, 'edit'])->name('sites.edit');
Route::put('/sites/{site}', [SiteController::class, 'update'])->name('sites.update');
Route::post('/sites/{site}/regenerate/{section}', [SiteController::class, 'regenerate'])->name('sites.regenerate');
Route::post('/sites/{site}/publish', [SiteController::class, 'publish'])->name('sites.publish');
Route::get('/s/{slug}', [SiteController::class, 'show'])->name('public');
