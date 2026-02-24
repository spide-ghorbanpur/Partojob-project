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

Route::group(['prefix' => 'panel', 'middleware' => ['auth', 'panel.access', 'role:employer']], function () {
    Route::get('my-advertisements/list', \Modules\MyAdvertisements\Livewire\MyAdvertisementsList::class)->name('panel.my-advertisements.list');
    Route::get('advertisements/create', \Modules\MyAdvertisements\Livewire\CreateAdvertisement::class)->name('panel.advertisements.create');
    Route::get('advertisements/edit/{id}', \Modules\MyAdvertisements\Livewire\EditAdvertisement::class)->name('panel.advertisements.edit');

    Route::get('received-resume/{id}', \Modules\MyAdvertisements\Livewire\ReceivedResume::class)->name('panel.resume-received.list');
    Route::get('received-resume/show/{id}', \Modules\MyAdvertisements\Livewire\ReceivedResumeShow::class)->name('panel.resume-received.show');
});
