<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;



/*
|--------------------------------------------------------------------------
| Public Routes (Accessible to everyone)
|--------------------------------------------------------------------------
*/

// Admin Authentication Routes
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


// Public-facing Candidate Routes (for applicants to submit)
// No middleware here, as these are public routes
Route::get('/candidate/create', [CandidateController::class, 'create'])->name('candidate.create');
Route::post('/candidate', [CandidateController::class, 'store'])->name('candidate.store');

// Your public home page
Route::get('/', [JobController::class, 'home']);

/*

|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
| These routes are protected by authentication and permission checks.
| The 'admin' middleware is your custom check to ensure the user is an admin.
| The 'prevent-back-history' prevents going back after logout.
| The 'permission' middleware is used for fine-grained access control.
*/
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'prevent-back-history']], function () {

    // Main Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    /*
    |----------------------------------------------------------------------
    | Job Routes (Protected by `view_jobs` permission)
    |----------------------------------------------------------------------
    */
        Route::get('/job', [JobController::class, 'index'])->name('job.index');
        Route::get('/job/{job}/edit', [JobController::class, 'edit'])->name('job.edit');
        Route::put('/job/{job}', [JobController::class, 'update'])->name('job.update');


    // Individual permissions for actions that require more than 'view'
    Route::post('/job', [JobController::class, 'store'])->name('job.store')->middleware('permission:create_jobs');
    Route::get('/job/create', [JobController::class, 'create'])->name('job.create')->middleware('permission:create_jobs');
    Route::delete('/job/{job}', [JobController::class, 'destroy'])->name('job.destroy')->middleware('permission:delete_jobs');

    /*
    |----------------------------------------------------------------------
    | Candidate & Interview Routes (Protected by `view_candidates` permission)
    |----------------------------------------------------------------------
    */
        Route::get('/candidate/list', [CandidateController::class, 'index'])->name('candidate.index');
        Route::get('/candidate/{id}', [CandidateController::class, 'show'])->name('candidate.show');
        Route::get('/candidates/{id}/interviews/create', [InterviewController::class, 'create'])->name('interviews.create');

    // Individual permissions for actions that require more than 'view'
    Route::get('/candidate/{candidate}/edit', [CandidateController::class, 'edit'])->name('candidate.edit')->middleware('permission:edit_candidates');
    Route::put('/candidate/{candidate}', [CandidateController::class, 'update'])->name('candidate.update')->middleware('permission:edit_candidates');
    Route::delete('/candidate/{candidate}', [CandidateController::class, 'destroy'])->name('candidate.destroy')->middleware('permission:delete_candidates');
    Route::patch('/candidates/{candidate}/status/{status}', [CandidateController::class, 'updateStatus'])->name('candidates.updateStatus')->middleware('permission:update_candidate_status');
    Route::post('/candidates/{id}/interviews', [InterviewController::class, 'store'])->name('interviews.store')->middleware('permission:schedule_interviews');
Route::resource('students',StudentController::class);

    /*
    |----------------------------------------------------------------------
    | Superadmin-Specific Routes (Protected by `manage_permissions`)
    |----------------------------------------------------------------------
    | These routes are typically only for the superadmin.
    */

    
    // This is the missing route for the permissions grid



    
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index'); 

    // This route shows the form to create a new permission
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');

    
    // This route handles updating permissions
    Route::post('/permissions/update', [PermissionController::class, 'update'])->name('permissions.update');
    
 Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/index', [UserController::class, 'index'])->name('users.index');
        Route::get('/admin/users/{user}/assign-roles', [UserController::class, 'showAssignRolesForm'])->name('users.assign-roles.show');
        Route::post('/admin/users/{user}/assign-roles', [UserController::class, 'assignRole'])->name('users.assign-roles.store');


    
    // Moved role routes into a group for clarity and added the correct GET route.
        Route::get('/', [UserController::class, 'listRoles'])->name('roles.index');
        Route::get('create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/', [RoleController::class, 'store'])->name('roles.store');
});
