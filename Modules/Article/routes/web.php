<?php

use Illuminate\Support\Facades\Route;
use Modules\Article\Http\Controllers\ArticleController;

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


Route::group(['prefix' => '/article'], function () {
    Route::get('/category/{categorySlug?}', \Modules\Article\Livewire\Article::class)->name('article.category.show');
    Route::get('/{slug}', \Modules\Article\Livewire\SingleArticle::class)->name('article.single');
    Route::get('/', \Modules\Article\Livewire\Article::class)->name('article');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::group(['prefix' => 'article'], function () {
        Route::get('/', \Modules\Article\Livewire\Admin\ArticleList::class)->name('admin.article');
        Route::get('create', \Modules\Article\Livewire\Admin\ArticleCreate::class)->name('admin.article.create');
        Route::get('edit/{id}', \Modules\Article\Livewire\Admin\ArticleEdit::class)->name('admin.article.edit');

        Route::group(['prefix' => 'comments'], function () {
            Route::get('/', \Modules\Article\Livewire\Comments\Admin\ArticleCommentsList::class)->name('admin.article.comments');
            Route::get('/{id}', \Modules\Article\Livewire\Comments\Admin\ArticleCommentEdit::class)->name('admin.article.comments.edit');
        });

        Route::group(['prefix' => 'category'], function () {
            Route::get('/', \Modules\Article\Livewire\Category\Admin\CategoryList::class)->name('admin.article.category');
            Route::get('edit/{id}', \Modules\Article\Livewire\Category\Admin\CategoryEdit::class)->name('admin.article.category.edit');
        });
    });
});
