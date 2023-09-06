<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Course;
use App\Models\User;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        $courses = Course::all();
        $users = User::all(); // assuming you have a User model

        return view('admin.departmentCourse', [
            'departments' => $departments,
            'courses' => $courses,
            'users' => $users,
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'deptName' => 'required|string|max:255',
        ]);

        DB::table('departments')->insert([
            'deptName' => $request->input('deptName'),
        ]);

        return redirect()->route('departmentCourse')->with('success', 'Department Added Successfully!')->with('form', 'department');
    }
}
