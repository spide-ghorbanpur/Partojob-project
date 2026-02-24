<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\Http\Controllers\CompanyController;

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

Route::group(['prefix' => 'compaies'], function () {
    Route::get('/', \Modules\Company\Livewire\CompanySingle::class)->name('companies');
    Route::get('/{slug}', \Modules\Company\Livewire\CompanySingle::class)->name('companies.show');
});


Route::group(['prefix' => 'panel', 'middleware' => ['auth', 'panel.access', 'role:employer']], function () {
    Route::get('company/edit', \Modules\Company\Livewire\CompanyEdit::class)->name('panel.company.edit');
});
