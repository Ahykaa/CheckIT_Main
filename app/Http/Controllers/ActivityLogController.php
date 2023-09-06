<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ActivityLog;
use Spatie\Activitylog\Models\Activity;


class ActivityLogController extends Controller
{

    
    public function index()
    {
        
        return view('admin.activityLog');
    }


}