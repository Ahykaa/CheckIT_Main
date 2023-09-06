<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManageUserController;
use App\Http\Controllers\ManageRoleController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\StudentAttendanceController;



Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/getlogout', [LoginController::class, 'logout'])->name('getlogout');


Route::post('admin.register', [ManageRoleController::class, 'register'])->name('admin.register');
// Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/studentDashboard', [StudentController::class, 'index'])->name('student.dashboard');


Route::get('manageUser', [ManageUserController::class, 'index'])->name('manageUser');
Route::get('manageRole', [ManageRoleController::class, 'index'])->name('manageRole');


Route::get('departmentCourse', [DepartmentController::class, 'index'])->name('departmentCourse');
Route::post('departmentCourse', [DepartmentController::class, 'create'])->name('department.create');

Route::get('course', [CourseController::class, 'index'])->name('course');
Route::post('addCourse', [CourseController::class, 'create'])->name('addCourse');

Route::get('/users/{id}', [ManageUserController::class, 'viewUser'])->name('userView');

Route::get('/userEdit/{id}', [ManageUserController::class, 'editUser'])->name('userEdit');
Route::put('/userEdit/{id}', [ManageUserController::class, 'update'])->name('userUpdate');

Route::delete('/users/{id}', [ManageUserController::class, 'softDelete'])->name('users.softDelete');

Route::get('activityLog', [ActivityLogController::class, 'index'])->name('activityLog');

Route::get('event', [EventController::class, 'index'])->name('event');
Route::post('eventCreate', [EventController::class, 'create'])->name('event.create');

Route::get('fines', [FineController::class , 'index'])->name('fines');
Route::get('fines.store', [FineController::class, 'store'])->name('fines.store');
// Route::post('fines.store', [FineController::class, 'store'])->name('fines.store');


Route::get('attendance/{eventId}', [AttendanceController::class, 'attendance'])->name('attendance');

// Route::get('timeIn/{eventId}', [AttendanceController::class, 'insertIn'])->name('timeIn');
// Route::get('timeOut/{eventId}', [AttendanceController::class, 'insertOut'])->name('timeOut');

Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});


Route::get('admin.events', [AdminController::class, 'fetchEvents'])->name('admin.events');

Route::get('admin.dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('student.dashboard', [StudentController::class, 'index'])->name('student.dashboard');

Route::post('getmanageRole', [ManageRoleController::class, 'update'])->name('getmanageRole');

// Student View
Route::get('student.fines', [StudentController::class, 'indexFine'])->name('student.fines');

Route::get('timeIn/{eventId}', [StudentAttendanceController::class, 'insertIn'])->name('timeIn');
Route::get('timeOut/{eventId}', [StudentAttendanceController::class, 'insertOut'])->name('timeOut');

Route::get('activityLogs', [ActivityLogController::class, 'index'])->name('activityLogs');