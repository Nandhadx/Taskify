<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HandlerController;

Auth::routes();

Route::get('/log_in', [HandlerController::class, 'login'])->name('login.userall');

Route::post('/sign', [LoginController::class, 'sign'])->name('sign');
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup');

Route::middleware(['auth', 'user-access:user'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

Route::middleware(['auth', 'user-access:admin'])->group(function () {
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::post('/admin/newfolder', [HomeController::class, 'newfolder'])->name('admin.newfolder');
    Route::post('/admin/newteam', [HomeController::class, 'newteam'])->name('admin.newteam');
    Route::post('/admin/newproject', [HomeController::class, 'newproject'])->name('admin.newproject');
    Route::post('/admin/newteamuser', [HomeController::class, 'newteamuser'])->name('admin.newteamuser');
    Route::post('/admin/projectsave', [HomeController::class, 'projectsave'])->name('admin.projectsave');
    Route::get('/admin/get-project-details/{projectId}', [HomeController::class, 'getProjectDetails'])->name('admin.getProjectDetails');
    Route::get('/admin/chat/', [HomeController::class, 'chat'])->name('admin.chat');
});

Route::middleware(['auth', 'user-access:manager'])->group(function () {
    Route::get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home');
});
