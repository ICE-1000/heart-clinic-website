<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/news/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/downloads/{slug}', [DownloadController::class, 'show'])->name('downloads.show');
Route::get('/downloads/{slug}/file', [DownloadController::class, 'file'])->name('downloads.file');

// Pages last, so they never shadow the routes above (or /admin, registered by Filament).
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '(?!(?:admin|livewire|filament|storage|vendor|css|js|up)$)[A-Za-z0-9_-]+')
    ->name('pages.show');
