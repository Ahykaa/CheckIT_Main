<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Department;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        $departments = Department::all();
        $course = null;
        return view('admin.departmentCourse', [
            'departments' => $departments,
            'courses' => $courses,
            'course' => $course,
            'addCourseForm' => true,
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'courseName' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);

        $course = new Course([
            'courseName' => $request->input('courseName'),
            'department_id' => $request->input('department_id'),
        ]);
        $course->save();

        return redirect()->route('departmentCourse')->with('success', 'Course Added Successfully!')->with('form', 'course');
    }
}


