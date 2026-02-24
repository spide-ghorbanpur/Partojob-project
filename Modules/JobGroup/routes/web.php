<?php

use Illuminate\Support\Facades\Route;
use Modules\JobGroup\Http\Controllers\JobGroupController;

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

Route::group(['prefix' => '/job-group'], function () {
    Route::get('/{slug}', \Modules\JobGroup\Livewire\Admin\JobGroupList::class)->name('job_group.single');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin.access']], function () {
    Route::group(['prefix' => 'resources'], function () {
        Route::get('job-group', \Modules\JobGroup\Livewire\Admin\JobGroupList::class)->name('resources.job_group.list');
        Route::get('job-group/create', \Modules\JobGroup\Livewire\Admin\JobGroupCreate::class)->name('resources.job_group.create');
        Route::get('job-group/edit/{id}', \Modules\JobGroup\Livewire\Admin\JobGroupEdit::class)->name('resources.job_group.edit');
    });
});
