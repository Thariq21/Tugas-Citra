<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WebsiteController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::controller(PostController::class)->group(function () {
    Route::get('/posts', 'posts')->name('posts');
    Route::get('/post/newpost', 'newpost')->name('newpost');
    Route::get('post/editpost/{id}', 'editpost')->name('editpost');
    Route::post('/post/storepost','storepost')->name('storepost');
    Route::post('/post/updatepost/{id}','updatepost')->name('updatepost');
    Route::get('/post/hapuspost/{id}','hapuspost')->name('hapuspost');
});

Route::controller(WebsiteController::class)->group(function () {
    Route::get('/', 'index')->name('web.index');
    Route::get('/artikel/{id}','detailartikel')->name('detailartikel');
    Route::get('/kategori/{id}','kategori')->name('kategori');
});