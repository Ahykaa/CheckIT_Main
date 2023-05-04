<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Course;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $request
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $request)
    {
        return Validator::make($request, [
            'firstName' => ['required', 'string', 'max:255'],
            'middleName' => ['nullable', 'string',  'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'string', 'in:male,female'],
            'idNum' => ['required', 'string', 'regex:/[89]\d{5}/'],
            'email' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'yrlvl' => ['required', 'string', 'in:1st,2nd,3rd,4th'],
            'department_name' => ['required', 'string'],
            'course_name' => ['required', 'string'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $request)
    {
        return User::create([
            'firstName' => $request['firstName'],
            'lastName' => $request['lastName'],
            'lastName' => $request['lastName'],
            'suffix' => $request['suffix'],
            'gender' => $request['gender'],
            'idNum' => $request['idNum'],
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
            'yrlvl' => $request['yrlvl'],
            'department_name' => $request['department_name'],
            'course_name' => $request['course_name'],
        ]);
    }
    public function showRegistrationForm()
{
    $departments = Department::all();
    $courses = Course::all();

    return view('auth.register', compact('departments', 'courses'));
}

}
