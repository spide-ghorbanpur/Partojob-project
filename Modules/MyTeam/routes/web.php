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
    Route::get('my-teams/list', \Modules\MyTeams\Livewire\MyTeamsList::class)->name('panel.my-teams.list');
    Route::get('teams/create', \Modules\MyTeams\Livewire\CreateTeam::class)->name('panel.teams.create');
    Route::get('teams/edit/{id}', \Modules\MyTeams\Livewire\EditTeam::class)->name('panel.teams.edit');

});
