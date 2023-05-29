<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
       $users = User::all(); // Fetch users data from the User model

        return view('admin.dashboard', ['users' => $users]);
    }




}