<?php

use Illuminate\Support\Facades\Route;
use Modules\Team\Http\Controllers\TeamController;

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

Route::group(['prefix' => 'team'], function () {
    Route::get('/', \Modules\Team\Livewire\Team::class)->name('team');
    Route::get('/{slug}', \Modules\Team\Livewire\TeamSingle::class)->name('team.show');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::group(['prefix' => 'team'], function () {
        Route::get('/', \Modules\Team\Livewire\Admin\TeamList::class)->name('admin.team.list');
        Route::get('/edit/{id}', \Modules\Team\Livewire\Admin\TeamEdit::class)->name('admin.team.edit');
    });
});
