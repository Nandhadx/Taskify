<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HandlerController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TokenController;

// Authentication routes
Auth::routes();

// Guest routes
Route::get('/', [HandlerController::class, 'login'])->name('login.admin'); // Landing page for admin login
Route::post('/signup', [RegisterController::class, 'signup'])->name('signup'); // User registration
Route::post('/adminsignin', [RegisterController::class, 'adminsignin'])->name('adminsignin'); // Admin login
Route::get('/get-token-count', 'TokenController@getTokenCount'); // Get token count
Route::post('/logout-user', 'TokenController@logoutUser'); // Logout user
Route::get('get-token-count', [TokenController::class, 'getTokenCount']); // Get token count (alternative route)
Route::get('logout-user', [TokenController::class, 'logoutUser']); // Logout user (alternative route)
Route::get('logoutall', [TokenController::class, 'logoutall'])->name('logoutall'); // Logout all sessions
Route::get('/workerlogin', [HandlerController::class, 'workerlogin'])->name('workerlogin.user'); // Worker login
Route::post('/workersignin', [RegisterController::class, 'workersignin'])->name('workersignin'); // Worker signin
Route::get('/visitorlogin', [HandlerController::class, 'visitorlogin'])->name('login.visitor'); // Visitor login
Route::post('/visitorsignup', [RegisterController::class, 'visitorsignup'])->name('visitorsignup'); // Visitor signup

// User routes
Route::middleware(['auth', 'user-access:user'])->group(function () {
    // User-specific routes
    Route::get('/user/workercodeverify', [HomeController::class, 'workercodeverify'])->name('user.workercodeverify'); // User code verification
    Route::post('/user/workercodeverifypost', [HomeController::class, 'workercodeverifypost'])->name('user.workercodeverifypost'); // Post user code verification
    Route::get('/user/getProjectsfilter/', [HomeController::class, 'getProjectsfilteruser'])->name('user.getProjectsfilter'); // Get filtered projects for user
    Route::get('/home', [HomeController::class, 'getfilterusers'])->name('home'); // User dashboard
    Route::get('/projectsalluser', [HomeController::class, 'getProjectsalluser']); // Get all projects for user
    Route::get('get-project-details/{projectId}', [HomeController::class, 'getProjectDetailsuser'])->name('getProjectDetails'); // Get project details for user
    Route::get('/get-messagesuser/{proId}', [MessageController::class, 'getMessagesuser'])->name('getMessagesuser'); // Get messages for user
    Route::get('userchat', [HomeController::class, 'userchat'])->name('userchat'); // User chat
    Route::get('/user/groupchatuser/{id}', [HomeController::class, 'usergroupchat'])->name('user.groupchat'); // User group chat
});

// Admin routes
Route::middleware(['auth', 'user-access:admin'])->group(function () {
    // Admin-specific routes
    Route::get('/admin/codeverify', [HomeController::class, 'codeverify'])->name('admin.codeverify'); // Admin code verification
    Route::post('/admin/codeverifypost', [HomeController::class, 'codeverifypost'])->name('admin.codeverifypost'); // Post admin code verification
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home'); // Admin home
    Route::get('/admin/profile', [HomeController::class, 'adminprofile'])->name('admin.profile'); // Admin profile
    Route::get('/admin/visitor', [HomeController::class, 'adminvisitor'])->name('admin.visitor'); // Admin profile
    Route::get('/admin/visitors', [HomeController::class, 'adminvisitors'])->name('visitor.index'); // Admin profile
    Route::post('/admin/visitors', [HomeController::class, 'adminvisitorsstore'])->name('visitor.store'); // Admin profile
    Route::get('/admin/visitors/{id}', [HomeController::class, 'adminvisitorsdelete'])->name('visitor.destroy'); // Admin profile
    Route::get('/admin/meeting', [HomeController::class, 'adminmeeting'])->name('admin.meeting'); // Admin profile
    Route::post('/admin/meeting', [HomeController::class, 'adminmeetingpost'])->name('admin.meetingpost'); // Admin profile
    Route::get('/admin/pricing', [HomeController::class, 'Pricing'])->name('admin.Pricing'); // Admin profile
    Route::get('/admin/saveprojects', [HomeController::class, 'saveprojects'])->name('admin.saveprojects'); // Admin profile
    Route::get('/admin/saveprojectsall', [HomeController::class, 'getProjectssaveall'])->name('admin.getProjectssaveall'); // Admin profile
    Route::post('/admin/profile/', [HomeController::class, 'adminprofilepost'])->name('admin.profile.post'); // Post admin profile
    Route::get('/admin/monthly-completed-projects', [HomeController::class, 'monthlyCompletedProjects'])->name('admin.chart.data'); // Monthly completed projects
    Route::get('/admin/project-counts', [HomeController::class, 'getProjectCounts']); // Get project counts for admin
    Route::get('/admin/projects', [HomeController::class, 'getProjects']); // Get projects for admin
    Route::get('/admin/projectsall', [HomeController::class, 'getProjectsall']); // Get all projects for admin
    Route::get('/admin/projectcomplete', [HomeController::class, 'projectcomplete']); // Complete project for admin
    Route::get('/admin/showStatusCounts', [HomeController::class, 'showStatusCounts'])->name('admin.showStatusCounts'); // Show status counts for admin
    Route::get('/admin/search', [HomeController::class, 'search'])->name('admin.search'); // Search for admin
    Route::get('/admin/getfilter', [HomeController::class, 'getfilter'])->name('getfilter'); // Get filter for admin
    Route::post('/admin/newfolder', [HomeController::class, 'newfolder'])->name('admin.newfolder'); // Create new folder for admin
    Route::post('/admin/newteam', [HomeController::class, 'newteam'])->name('admin.newteam'); // Create new team for admin
    Route::post('/admin/newpeople', [HomeController::class, 'newpeople'])->name('admin.newpeople'); // Add new people for admin
    Route::post('/admin/newproject', [HomeController::class, 'newproject'])->name('admin.newproject'); // Create new project for admin
    Route::post('/admin/newteamuser', [HomeController::class, 'newteamuser'])->name('admin.newteamuser'); // Add new team user for admin
    Route::post('/admin/projectsave', [HomeController::class, 'projectsave'])->name('admin.projectsave'); // Save project for admin
    Route::get('/admin/delete-folder/{id}', [HomeController::class, 'deleteFolder'])->name('admin.folder.delete'); // Delete folder for admin
    Route::post('/admin/update-folder/{id}', [HomeController::class, 'updateFolder'])->name('admin.folder.updateFolder'); // Update folder for admin
    Route::get('/admin/projectview/{id}', [HomeController::class, 'ProjectView'])->name('admin.project.view'); // View project for admin
    Route::get('/admin/get-project-details/{projectId}', [HomeController::class, 'getProjectDetails'])->name('admin.getProjectDetails'); // Get project details for admin
    Route::get('/admin/getProjectsfilter/', [HomeController::class, 'getProjectsfilter'])->name('admin.getProjectsfilter'); // Get filtered projects for admin
    Route::get('/admin/adminchat/', [HomeController::class, 'adminchat'])->name('admin.adminchat'); // Admin chat
    Route::get('/admin/notify', [HomeController::class, 'notify'])->name('admin.notify'); // Admin notifications
    Route::get('groupchatadmin/{id}', [HomeController::class, 'admingroupchat'])->name('admin.groupchat'); // Group chat for admin
    Route::get('groupteamchatadmin/{id}', [HomeController::class, 'adminteamchat'])->name('admin.adminteamchat'); //team chat for admin
    // Debug Routes
    Route::get('addpackage/{id}', [HomeController::class, 'addpackagedebug']); //team chat for admin
});

// Manager routes
Route::middleware(['auth', 'user-access:manager'])->group(function () {
    // Manager-specific routes
    Route::post('/manager/managercodeverifypost', [HomeController::class, 'managercodeverifypost'])->name('manager.managercodeverifypost'); // Post manager code verification
    Route::get('/manager/home', [HomeController::class, 'managerHome'])->name('manager.home'); // Manager home
});
