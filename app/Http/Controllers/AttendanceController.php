<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Models\Event;

class AttendanceController extends Controller
{
    public function attendance()
    {
        return view('fines.attendance');
    }

    public function insertIn(Request $request)
    {
        $user = Auth::user();
        $ldate = date('Y-m-d H:i:s');
        $event = Event::find($request->eventId);

        $attendances = new Attendance();
        $attendances->studentId = $user->idNum;
        $attendances->timeIn = $ldate;

        if ($event) {
            $attendances->eventId = $event->id;
        }

        $attendances->save();

        $status = 'Successfully Time In';
        return view('fines.attendance', compact('status'));
    }
}


