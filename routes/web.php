<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HandlerController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TokenController;
Auth::routes();
Route::get('/', [HandlerController::class, 'login'])->name('login.admin');
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup');
Route::post('/adminsignin', [RegisterController::class, 'adminsignin'])->name('adminsignin');
Route::get('/get-token-count', 'TokenController@getTokenCount');
Route::post('/logout-user', 'TokenController@logoutUser');
Route::get('get-token-count', [TokenController::class, 'getTokenCount']);
Route::get('logout-user', [TokenController::class, 'logoutUser']);
Route::get('logoutall', [TokenController::class, 'logoutall'])->name('logoutall');
Route::get('/workerlogin', [HandlerController::class, 'workerlogin'])->name('workerlogin.user');
Route::post('/workersignin', [RegisterController::class, 'workersignin'])->name('workersignin');
Route::get('/visitorlogin', [HandlerController::class, 'visitorlogin'])->name('login.visitor');
Route::post('/visitorsignup', [RegisterController::class, 'visitorsignup'])->name('visitorsignup');
Route::middleware(['auth', 'user-access:user'])->group(function () {
    Route::get('/user/workercodeverify', [HomeController::class, 'workercodeverify'])->name('user.workercodeverify');
    Route::post('/user/workercodeverifypost', [HomeController::class, 'workercodeverifypost'])->name('user.workercodeverifypost');
    Route::get('/home', [HomeController::class, 'getfilterusers'])->name('home');
    Route::get('/getfilter', [HomeController::class, 'getfilterusers'])->name('getfilter');
    Route::get('/projectsalluser', [HomeController::class, 'getProjectsalluser']);
    Route::get('get-project-details/{projectId}', [HomeController::class, 'getProjectDetailsuser'])->name('getProjectDetails');
    Route::get('/get-messagesuser/{proId}', [MessageController::class, 'getMessagesuser'])->name('getMessagesuser');
    Route::get('userchat', [HomeController::class, 'userchat'])->name('userchat');
    Route::get('groupchatuser/{id}', [HomeController::class, 'usergroupchat'])->name('groupchat');
});

Route::middleware(['auth', 'user-access:admin'])->group(function () {
    Route::get('/admin/codeverify', [HomeController::class, 'codeverify'])->name('admin.codeverify');
    Route::post('/admin/codeverifypost', [HomeController::class, 'codeverifypost'])->name('admin.codeverifypost');



    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::get('/admin/profile', [HomeController::class, 'adminprofile'])->name('admin.profile');






    Route::get('/admin/projects', [HomeController::class, 'getProjects']);
    Route::get('/admin/projectsall', [HomeController::class, 'getProjectsall']);
    Route::get('/admin/projectcomplete', [HomeController::class, 'projectcomplete']);
    Route::get('/admin/showStatusCounts', [HomeController::class, 'showStatusCounts'])->name('admin.showStatusCounts');
    Route::get('/admin/search', [HomeController::class, 'search'])->name('admin.search');
    Route::get('/admin/chat/{id}', [HomeController::class, 'chat'])->name('admin.chat');
    Route::get('/admin/getfilter', [HomeController::class, 'getfilter'])->name('getfilter');
    Route::post('/admin/newfolder', [HomeController::class, 'newfolder'])->name('admin.newfolder');
    Route::post('/admin/newteam', [HomeController::class, 'newteam'])->name('admin.newteam');
    Route::post('/admin/newpeople', [HomeController::class, 'newpeople'])->name('admin.newpeople');
    Route::post('/admin/newproject', [HomeController::class, 'newproject'])->name('admin.newproject');
    Route::post('/admin/newteamuser', [HomeController::class, 'newteamuser'])->name('admin.newteamuser');
    Route::post('/admin/projectsave', [HomeController::class, 'projectsave'])->name('admin.projectsave');
    Route::get('/admin/get-project-details/{projectId}', [HomeController::class, 'getProjectDetails'])->name('admin.getProjectDetails');
    Route::post('/send-message', [MessageController::class, 'sendMessage'])->name('sendMessage');
    Route::get('/get-messages/{proId}', [MessageController::class, 'getMessages'])->name('getMessages');
    Route::get('/get-new-messages-count/{proId}', [MessageController::class, 'getNewMessagesCount'])->name('getNewMessagesCount');
    Route::get('adminchat/', [HomeController::class, 'adminchat'])->name('admin.adminchat');
    Route::get('groupchatadmin/{id}', [HomeController::class, 'admingroupchat'])->name('admin.groupchat');


    Route::get('/admin/notify', [HomeController::class, 'notify'])->name('admin.notify');

});

Route::middleware(['auth', 'user-access:manager'])->group(function () {
    Route::post('/manager/managercodeverifypost', [HomeController::class, 'managercodeverifypost'])->name('manager.managercodeverifypost');
    Route::get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home');
});
