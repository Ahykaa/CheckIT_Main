<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Course;

class ManageRoleController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->get();
        $departments = Department::all();
        $courses = Course::all();

        return view('admin.manageRole', ['users' => $users, 'departments' => $departments, 'courses' => $courses]);
    }

    public function update(Request $request)
    {

        // Validate the registration data
        $validatedData = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'idNum' => 'required|regex:/[89]\d{5}/|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'gender' => 'required|string|in:male,female',
            'yrlvl' => 'required|string|in:1st,2nd,3rd,4th',
            // Enclose valid values in an array
            'department_name' => 'required|string',
            'course_name' => 'required|string',
            'role' => 'required|string',
            'position' => 'required|string|in:president,treasurer,auditor,other',
            

        ]);

        // Create a new user
        $users = User::create([
            'firstName' => $validatedData['firstName'],
            'lastName' => $validatedData['lastName'],
            'idNum' => $validatedData['idNum'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'gender' => $validatedData['gender'],
            'yrlvl' => $validatedData['yrlvl'],
            'department_name' => $validatedData['department_name'],
            'course_name' => $validatedData['course_name'],
            'role' => $validatedData['role'],
            'position' => $validatedData['position'],
        ]);

        $users->save();
        $users = User::where('role', 'admin')->get();
        $departments = Department::all();
        $courses = Course::all();
        return view('admin.manageRole', ['users' => $users, 'departments' => $departments, 'courses' => $courses]);
    }



}