<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class FineController extends Controller
{
    public function index()
    {
        $events =DB::table('events')->get();
        return view('fines.indexFines')->with('events', $events);
    }
    public function minus()
    {
        
    }
}
