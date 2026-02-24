<?php

use Illuminate\Support\Facades\Route;
use Modules\MyAccount\Http\Controllers\MyAccountController;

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

Route::group(['prefix' => 'panel', 'middleware' => ['auth', 'panel.access']], function () {
    Route::get('/my-account/security', \Modules\MyAccount\Livewire\SecurityAccount::class)->name('panel.account.security');
    Route::get('/alarms', \Modules\MyAccount\Livewire\Alarm::class)->name('panel.account.alarms');
});
