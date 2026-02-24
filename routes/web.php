<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


/* Clear Cache */
Route::get('clear-cache', function () {

//    Artisan::call('migrate');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    \Illuminate\Support\Facades\Artisan::call('view:clear');
//    Artisan::call('schedule:run');
//    Artisan::call('config:cache');
    return 'DONE';
});
Route::get('migrate', function () {
    Artisan::call('migrate');
});
Route::get('du', function () {
    Artisan::call('composer du');
});
