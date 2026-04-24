<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

Route::get('/', function () {
    return redirect('/top-news');
});

// 🔥 MAIN ROUTES
Route::get('/top-news', [NewsController::class, 'index'])->name('top-news');
Route::get('/all-news', [NewsController::class, 'allNews'])->name('all-news');
Route::get('/category/{name}', [NewsController::class, 'category'])->name('category');
Route::get('/detail-news/{id}', [NewsController::class, 'detail'])->name('detail-news');

// 🔥 BONUS ROUTES (dari controller full)
Route::get('/live', [NewsController::class, 'live'])->name('live');
Route::get('/trending', [NewsController::class, 'trending'])->name('trending');

Route::get('/admin/news', [NewsController::class, 'adminIndex']);
Route::get('/admin/news/create', [NewsController::class, 'create']);
Route::post('/admin/news/store', [NewsController::class, 'store']);
Route::get('/admin/news/edit/{id}', [NewsController::class, 'edit']);
Route::post('/admin/news/update/{id}', [NewsController::class, 'update']);
Route::post('/admin/news/delete/{id}', [NewsController::class, 'delete']);
Route::post('/admin/news/toggle/{id}', [NewsController::class, 'toggle']);
Route::post('/comment/{id}', [NewsController::class, 'comment']);
