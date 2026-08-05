<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarModelController;
use App\Http\Controllers\PricelistController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\FaqController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/models', [CarModelController::class, 'index'])->name('models.index');
Route::get('/models/{model:slug}', [CarModelController::class, 'show'])->name('models.show');
Route::get('/pricelist', [PricelistController::class, 'index'])->name('pricelist');
Route::get('/kontak', [LeadController::class, 'create'])->name('kontak');
Route::post('/kontak', [LeadController::class, 'store'])->name('kontak.store');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');