<?php

use Illuminate\Support\Facades\Route;
use Modules\SectionGroup\Http\Controllers\SectionGroupController;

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

Route::group(['prefix' => '/section-group'], function () {
    Route::get('/{slug}', \Modules\SectionGroup\Livewire\Admin\SectionGroupList::class)->name('section_group.single');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin.access']], function () {
    Route::group(['prefix' => 'resources'], function () {
         Route::get('section-group', \Modules\SectionGroup\Livewire\Admin\SectionGroupList::class)->name('resources.section_group.list');
        Route::get('section-group/create', \Modules\SectionGroup\Livewire\Admin\SectionGroupCreate::class)->name('resources.section_group.create');
        Route::get('section-group/edit/{id}', \Modules\SectionGroup\Livewire\Admin\SectionGroupEdit::class)->name('resources.section_group.edit');
    });
});
