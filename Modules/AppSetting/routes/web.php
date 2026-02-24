<?php

use Illuminate\Support\Facades\Route;
use Modules\AppSetting\Http\Controllers\AppSettingController;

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
    Route::prefix('setting')->group(function () {
        Route::get('general', \Modules\AppSetting\Livewire\GeneralSetting::class)->name('general-setting');
    });
});
