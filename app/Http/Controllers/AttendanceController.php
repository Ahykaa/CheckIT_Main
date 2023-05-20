<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\User;


class AttendanceController extends Controller
{
    public function attendance(Request $request, $eventId)
    {
        $status = '';

        if ($eventId) {
            $users = DB::table('users')
                ->join('attendances', 'users.idNum', '=', 'attendances.studentId')
                ->select('users.firstName', 'users.lastName', 'users.idNum', 'users.department_name', 'attendances.timeIn', 'attendances.timeOut')
                ->where('attendances.eventId', $eventId)
                ->get();
        } else {
            $users = [];
        }

        return view('fines.attendance', compact('users', 'status'));
    }

    public function insertIn(Request $request, $eventId)
    {
        $user = Auth::user();
        $ldate = date('Y-m-d H:i:s');
        $status = '';

        if ($eventId && $user) {
            $event = Event::find($eventId);

            if ($event) {
                $attendance = Attendance::where('studentId', $user->idNum)
                    ->where('eventId', $eventId)
                    ->whereNotNull('timeIn')
                    ->first();

                if ($attendance) {
                    $status = 'Already Sign In';
                } else {
                    $attendance = Attendance::where('studentId', $user->idNum)
                        ->where('eventId', $eventId)
                        ->first();

                    if (!$attendance) {
                        $attendance = new Attendance();
                        $attendance->studentId = $user->idNum;
                        $attendance->event()->associate($event);
                    }

                    $attendance->timeIn = $ldate;
                    $attendance->save();
                    $status = 'Successfully Sign In';
                }
            } 
        } 

        $users = DB::table('users')
            ->join('attendances', 'users.idNum', '=', 'attendances.studentId')
            ->select('users.firstName', 'users.lastName', 'users.idNum', 'users.department_name', 'attendances.timeIn', 'attendances.timeOut')
            ->where('attendances.eventId', $eventId)
            ->get();

        return view('fines.attendance', compact('users', 'status'));
    }

    public function insertOut(Request $request)
    {
        $user = Auth::user();
        $ldate = date('Y-m-d H:i:s');
        $status = '';

        if ($user) {
            $attendance = Attendance::where('studentId', $user->idNum)
                ->whereNotNull('timeIn')
                ->whereNull('timeOut')
                ->first();

            if ($attendance) {
                $attendance->timeOut = $ldate;
                $attendance->save();
                $status = 'Successfully Sign Out';
            } else {
                $status = 'No Sign In record found';
            }
        } else {
            $status = 'User Not Authenticated';
        }

        $users = DB::table('users')
            ->join('attendances', 'users.idNum', '=', 'attendances.studentId')
            ->select('users.firstName', 'users.lastName', 'users.idNum', 'users.department_name', 'attendances.timeIn', 'attendances.timeOut')
            ->where('users.idNum', $user->idNum)
            ->get();

        return view('fines.attendance', compact('users', 'status'));
    }


}


