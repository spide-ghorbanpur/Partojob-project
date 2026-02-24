<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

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
    Route::group(['prefix' => 'users'], function () {
        Route::get('/', \Modules\Users\Livewire\Users::class)->name('users');
        Route::get('/admin/list', \Modules\Users\Livewire\Admin::class)->name('admin.list');
        Route::get('/employer/list', \Modules\Users\Livewire\Employer::class)->name('employer.list');
        Route::get('/job_seeker/list', \Modules\Users\Livewire\Jobseeker::class)->name('job_seeker.list');
        Route::get('/job_seeker/resume/{id}', \Modules\Users\Livewire\Resume::class)->name('job_seeker.resume');
        Route::get('create', \Modules\Users\Livewire\UserCreate::class)->name('users-create');
        Route::get('edit/{id}', \Modules\Users\Livewire\UserEdit::class)->name('users-edit');
    });
});
