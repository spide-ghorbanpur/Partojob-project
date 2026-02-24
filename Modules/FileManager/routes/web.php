<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin.access']], function () {
    Route::group(['prefix' => 'file-manager'], function () {
        Route::get('/', \Modules\FileManager\Livewire\FileManager::class)->name('file-manager');
        Route::get('/upload', \Modules\FileManager\Livewire\FileManagerUploader::class)->name('file-manager-upload');
        Route::get('/{id}', \Modules\FileManager\Livewire\FileManagerShow::class)->name('file-manager-show');
    });
});
