<?php

use Illuminate\Support\Facades\Route;
use Modules\Partoyar\Http\Controllers\PartoyarController;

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

Route::group(['prefix' => 'panel/employer', 'middleware' => ['auth', 'panel.access' ]], function () {
    Route::get('partoyar/list', \Modules\Partoyar\Livewire\Employer\Lists::class)->name('panel.employer.partoyar.list');
    Route::get('partoyar/create',  \Modules\Partoyar\Livewire\Employer\Create::class)->name('panel.employer.partoyar.create');
    Route::get('partoyar/edit/{id}', \Modules\Partoyar\Livewire\Employer\Edit::class)->name('panel.employer.partoyar.edit');




});

Route::group(['prefix' => 'panel/jobseeker', 'middleware' => ['auth', 'panel.access' ]], function () {
    Route::get('partoyar/list', \Modules\Partoyar\Livewire\JobSeeker\Lists::class)->name('panel.jobseeker.partoyar.list');
    Route::get('partoyar/create',  \Modules\Partoyar\Livewire\JobSeeker\Create::class)->name('panel.jobseeker.partoyar.create');
    Route::get('partoyar/edit/{id}', \Modules\Partoyar\Livewire\JobSeeker\Edit::class)->name('panel.jobseeker.partoyar.edit');
});





Route::group(['prefix' => 'admin', 'middleware' => ['auth'  ]], function () {
    Route::get('partoyar/list', \Modules\Partoyar\Livewire\Admin\Lists::class)->name('admin.partoyar.list');
    Route::get('partoyar/edit/{id}', \Modules\Partoyar\Livewire\Admin\Edit::class)->name('admin.partoyar.edit');
    Route::get('partoyar/request/{id}', \Modules\Partoyar\Livewire\Admin\List_request::class)->name('admin.partoyar.request_list');

    Route::get('partoyar/jobseeker/list', \Modules\Partoyar\Livewire\Admin\Lists_jobseeker::class)->name('admin.partoyar.jobseeker.list');


});
Route::get('partoyar/list', \Modules\Partoyar\Livewire\Webpage\Lists::class)->name('webpage.partoyar.list');
Route::get('partoyar/{slug}', \Modules\Partoyar\Livewire\Webpage\Single::class)->name('webpage.partoyar.single');
