<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', \App\Livewire\Admin\Auth\Login\LoginStepUsername::class)->name('login');
Route::get('/login/otp', \App\Livewire\Admin\Auth\Login\LoginStepOTP::class)->name('confirm');
Route::get('/login/confirm-otp', \App\Livewire\Admin\Auth\Login\LoginStepConfirmOTP::class)->name('confirm-otp');
Route::get('/login/register', \App\Livewire\Admin\Auth\Login\LoginStepRegister::class)->name('register');
Route::get('/login/password', \App\Livewire\Admin\Auth\Login\LoginStepPassword::class)->name('password');
Route::get('/login/set-password', \App\Livewire\Admin\Auth\Login\LoginStepSetPassword::class)->name('set-password');
Route::get('/login/forget-password', \App\Livewire\Admin\Auth\Login\ForgetPassword::class)->name('forget-password');
Route::get('/login/otp-forget-password', \App\Livewire\Admin\Auth\Login\OTPForgetPassword::class)->name('otp-forget-password');
Route::get('/logout', function (){
    \Illuminate\Support\Facades\Auth::logout();
    \Illuminate\Support\Facades\Session::flush();
    return redirect()->route('login');
})->name('logout');
