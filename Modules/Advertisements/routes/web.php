<?php

use Illuminate\Support\Facades\Route;
use Modules\Advertisements\Http\Controllers\AdvertisementsController;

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

Route::group(['prefix' => 'advertisements'], function () {
    Route::get('/', \Modules\Advertisements\Livewire\Advertisements::class)->name('advertisements');
    Route::get('/{slug}', \Modules\Advertisements\Livewire\AdvertisementsSingle::class)->name('advertisements.show');
    Route::get('/search/result', \Modules\Advertisements\Livewire\AdvertisementsSearch::class)->name('search');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::group(['prefix' => 'advertisement'], function () {
        Route::get('/', \Modules\Advertisements\Livewire\Admin\AdvertisementsList::class)->name('admin.advertisements.list');
        Route::get('/edit/{id}', \Modules\Advertisements\Livewire\Admin\AdvertisementsEdit::class)->name('admin.advertisements.edit');
    });
});
