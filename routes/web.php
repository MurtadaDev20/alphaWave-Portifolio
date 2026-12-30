<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\HostingController;
use App\Http\Controllers\Frontend\LlmsController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\ProjectRequestController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/systems', [PageController::class, 'systems'])->name('systems');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/hosting', HostingController::class)->name('hosting');
Route::post('/hosting', [HostingController::class, 'store'])->middleware('throttle:5,1')->name('hosting.store');
Route::get('/process', [PageController::class, 'process'])->name('process');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', ContactController::class)->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/request-project', ProjectRequestController::class)->name('request-project');
Route::post('/request-project', [ProjectRequestController::class, 'store'])->middleware('throttle:3,1')->name('request-project.store');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

Route::get('/llms.txt', LlmsController::class)->name('llms');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
