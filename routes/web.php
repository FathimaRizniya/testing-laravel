<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminController;



// localhost:8000 show login page 
Route::get('/', function () {
    return redirect('/login');
});

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); //login page
Route::post('/login', [AuthController::class, 'login']);   // submit form it avaliable in AuthController 

// account routes
Route::get('/account', [AuthController::class, 'showAccount'])->name('account'); // click account it show account page
Route::post('/account', [AuthController::class, 'account']); // submit form it avaliable in AuthController 

// Dashboard page
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth'); // if user is login correctly it show dashoard it wrong it move to login page

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth'); // click the loginout page it move to login in this funtion availabele in AuthController 


// Student Course Routes

Route::get('/course/register', [CourseController::class, 'showForm'])->middleware('auth');
Route::post('/course/register', [CourseController::class, 'store'])->middleware('auth');

// Admin Routes

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Show Add Student Form
Route::get('/admin/student/add', [AdminController::class, 'showAddStudentForm'])->name('admin.addStudentForm');

// Handle Add Student Form Submission
Route::post('/admin/student/add', [AdminController::class, 'storeStudent'])->name('admin.storeStudent');

Route::get('/students/{id}/edit', [AdminController::class, 'edit'])->name('students.edit');
Route::post('/students/{id}/update', [AdminController::class, 'update'])->name('students.update');
Route::get('/students/{id}/delete', [AdminController::class, 'delete'])->name('students.delete');

