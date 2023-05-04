<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManageUserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CourseController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('manageUser', [ManageUserController::class, 'index'])->name('manageUsers');
Route::get('manageRole', function() {
    return view('admin/manageRole');
});

Route::get('departmentCourse', [DepartmentController::class, 'index'])->name('departmentCourse');
Route::post('departmentCourse', [DepartmentController::class, 'create'])->name('department.create');

Route::get('course', [CourseController::class, 'index'])->name('course');
Route::post('addCourse', [CourseController::class, 'create'])->name('addCourse');

