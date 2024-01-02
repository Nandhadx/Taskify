<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

/*------------------------------------------
--------------------------------------------
All Normal Users Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:user'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:admin'])->group(function () {
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::post('/admin/newfolder', [HomeController::class, 'newfolder'])->name('admin.newfolder');
    Route::post('/admin/newteam', [HomeController::class, 'newteam'])->name('admin.newteam');
    Route::post('/admin/newproject', [HomeController::class, 'newproject'])->name('admin.newproject');
<<<<<<< Updated upstream
=======
    Route::post('/admin/newteamuser', [HomeController::class, 'newteamuser'])->name('admin.newteamuser');
    // stepformroute
    Route::post('/admin/projectsave', [HomeController::class, 'projectsave'])->name('admin.projectsave');
    Route::get('/admin/get-project-details/{projectId}', [HomeController::class, 'getProjectDetails'])->name('admin.getProjectDetails');
    Route::get('/admin/chat/', [HomeController::class, 'chat'])->name('admin.chat');
>>>>>>> Stashed changes
});

/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:manager'])->group(function () {

    Route::get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home');
});
