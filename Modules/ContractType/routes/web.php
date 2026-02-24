<?php

use Illuminate\Support\Facades\Route;
use Modules\ContractType\Http\Controllers\ContractTypeController;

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

Route::group(['prefix' => '/contract-type'], function () {
    Route::get('/{slug}', \Modules\ContractType\Livewire\Admin\ContractTypeList::class)->name('contract_type.single');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin.access']], function () {
    Route::group(['prefix' => 'resources'], function () {
        Route::get('contract-type', \Modules\ContractType\Livewire\Admin\ContractTypeList::class)->name('resources.contract_type.list');
        Route::get('contract-type/create', \Modules\ContractType\Livewire\Admin\ContractTypeCreate::class)->name('resources.contract_type.create');
        Route::get('contract-type/edit/{id}', \Modules\ContractType\Livewire\Admin\ContractTypeEdit::class)->name('resources.contract_type.edit');
    });
});
