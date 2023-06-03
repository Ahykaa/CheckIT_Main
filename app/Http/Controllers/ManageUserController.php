<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Department;
use App\Models\Fine;
use DB;

class ManageUserController extends Controller
{
    public function index()
    {
        $users = User::with('course', 'department', 'fines')->where('role', 'student')->get();
        // dd($users);
        $departments = Department::all();
        $courses = Course::all();
        $fines = Fine::all();
        // dd($fines);
        return view('admin.manageUser', [
            'users' => $users,
            'departments' => $departments,
            'courses' => $courses,
            'fines' => $fines
        ]);
    }
    public function viewUser($id)
    {
        $user = User::findOrFail($id);
        $departments = Department::all();
        return view('admin.userView', ['user' => $user]);
    }
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $departments = Department::all();
        $courses = Course::all();
        return view('admin.userEdit', ['user' => $user, 'departments' => $departments, 'courses' => $courses]);
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // validate user input
        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'yrlvl' => 'required|string|max:255',
            'department_name' => 'required|exists:departments,id',
            'course_name' => 'required|exists:courses,id',
        ]);

        // update user data
        $user->firstName = $request->input('firstName');
        $user->lastName = $request->input('lastName');
        $user->yrlvl = $request->input('yrlvl');
        $user->department_name = $request->input('department_name');
        $user->course_name = $request->input('course_name');

        // save user data
        $user->save();

        // redirect to user list page
        return redirect()->route('userUpdate', ['id' => $user->id])->with('success', 'User updated successfully.');
    }
    public function softDelete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('manageUser', ['id' => $id])->with('success', 'User soft deleted successfully.');
    }
}
