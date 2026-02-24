<?php

use Illuminate\Support\Facades\Route;
use Modules\WebPages\Http\Controllers\WebPagesController;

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
    Route::group(['prefix' => 'editor'], function () {
        Route::get('/', \Modules\WebPages\Livewire\Admin\PageEditor::class)->name('admin.editor');
        Route::get('home-page', \Modules\WebPages\Livewire\Admin\HomePageEditor::class)->name('admin.editor.home-page');
    });
});

if (DB::connection()->getDatabaseName() !== '' && \Illuminate\Support\Facades\Schema::hasTable('users') && \App\Models\User::get()->count()) {
    Route::get('/', \Modules\WebPages\Livewire\WebPages\HomePage::class)->name('home');
} else {
    Route::get('/', \Modules\AppStartup\Livewire\AppStartup::class)->name('startup-app');
}
Route::get('/about-us', \Modules\WebPages\Livewire\WebPages\AboutPage::class)->name('about-us');
Route::get('/contact-us', \Modules\WebPages\Livewire\WebPages\ContactPage::class)->name('contact-us');
Route::get('/comingsoon', \Modules\WebPages\Livewire\WebPages\Comingsoon::class)->name('comingsoon');
