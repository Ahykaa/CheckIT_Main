<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Department;

class ManageUserController extends Controller
{
    public function index()
    {
        $users = User::with('course', 'department')->get();
        $departments = Department::all();
        $courses = Course::all();

        return view('admin.manageUser', [
            'users' => $users,
            'departments' => $departments,
            'courses' => $courses
        ]);
    }
}
