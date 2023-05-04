<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function index()
    {
        $users = User::all();
        return view('home')->with('users', $users);
    }
    public function __construct()
    {
        $this->middleware('auth');
    }

    
}
