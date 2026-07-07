<?php

use App\Http\Controllers\SiteContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteContentController::class, 'show'])->name('home');

Route::get('/admin', [SiteContentController::class, 'edit'])->name('admin.content.edit');
Route::post('/admin', [SiteContentController::class, 'update'])->name('admin.content.update');
