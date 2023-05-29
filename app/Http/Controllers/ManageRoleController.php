<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Course;

class ManageRoleController extends Controller
{
    public function index()
    {
        $users = User::all();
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
            'email' => 'required|email|unique:users',
            'idNum' => 'required|regex:/[89]\d{5}/|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string',
            'position' => 'required|string',
        ]);

        // Create a new user
        $user = User::create([
            'firstName' => $validatedData['firstName'],
            'lastName' => $validatedData['lastName'],
            'email' => $validatedData['email'],
            'idNum' => $validatedData['idNum'],
            'password' => bcrypt($validatedData['password']),
            'role' => $validatedData['role'],
            'position' => $validatedData['position'],
        ]);

        return view('getmanageRole', ['user' => $user]);
    }
}
