<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\Event;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Fine;
use DateTime;
use DateTimeZone;


class StudentController extends Controller
{
    public function index()
    {

        $users = User::all();
        $currentDateTime = Carbon::now();

        $upcomingEvents = DB::table('events')

            ->whereDate('eventDate', '>=', $currentDateTime->toDateString())
            ->where(function ($query) use ($currentDateTime) {
                $query->whereDate('eventDate', '>', $currentDateTime->toDateString())
                    ->orWhere(function ($query) use ($currentDateTime) {
                        $query->whereDate('eventDate', $currentDateTime->toDateString())
                            ->whereTime('eventTimeStart', '>', $currentDateTime->toTimeString());

                    });

            })
            ->orderBy('eventDate')
            ->orderBy('eventTimeStart')
            ->take(1)
            ->get();

        $ongoingEvent = DB::table('events')
            ->whereDate('eventDate', '=', $currentDateTime->toDateString())
            ->whereTime('eventTimeStart', '<=', $currentDateTime->toTimeString())
            ->whereTime('eventTimeEnd', '>=', $currentDateTime->toTimeString())
            ->first();

        $recentEvents = DB::table('events')
            ->where('eventDate', '<', $currentDateTime->toDateString())
            ->orWhere(function ($query) use ($currentDateTime) {
                $query->whereDate('eventDate', '=', $currentDateTime->toDateString())
                    ->whereTime('eventTimeEnd', '<=', $currentDateTime->toTimeString());
            })
            ->orderBy('eventDate', 'desc')
            ->orderBy('eventTimeEnd', 'desc')
            ->take(1)
            ->get()
            ->toArray();

        $data = [
            'upcomingEvents' => $upcomingEvents,
            'ongoingEvent' => $ongoingEvent,
            'recentEvents' => $recentEvents,
        ];


        $events = DB::table('events')
            ->where(function ($query) use ($currentDateTime) {
                $query->where('eventDate', '<', $currentDateTime->toDateString())
                    ->orWhere(function ($query) use ($currentDateTime) {
                        $query->whereDate('eventDate', $currentDateTime->toDateString())
                            ->whereTime('eventTimeEnd', '<=', $currentDateTime->toTimeString());
                    });
            })
            ->get();

        $userId = auth()->user()->idNum;

        $users = DB::table('users')
            ->leftJoin('attendances', function ($join) use ($userId) {
                $join->on('users.idNum', '=', 'attendances.studentId')
                    ->where('users.idNum', $userId);
            })
            ->rightJoin('events', 'events.id', '=', 'attendances.eventId')
            ->where(function ($query) use ($currentDateTime) {
                $query->where('events.eventDate', '<', $currentDateTime->toDateString())
                    ->orWhere(function ($query) use ($currentDateTime) {
                        $query->whereDate('events.eventDate', $currentDateTime->toDateString())
                            ->whereTime('events.eventTimeEnd', '<=', $currentDateTime->toTimeString());
                    });
            })
            ->select('events.eventName', 'attendances.timeIn', 'attendances.timeOut')
            ->get();


        return view('student.dashboard', compact('upcomingEvents', 'ongoingEvent', 'recentEvents', 'users', 'currentDateTime'))->with('json', $data);
    }

    public function indexFine()
    {

        $userId = auth()->user()->idNum;

        $fines = DB::table('fines')
            ->join('users', 'fines.studentId', '=', 'users.id')
            ->join('events', 'fines.eventId', '=', 'events.id')
            ->join('attendances', 'events.id', '=', 'attendances.eventId')
            ->where('users.idNum', $userId)
            ->select('events.eventName', 'fines.timeIn', 'fines.timeOut', 'fines.totalfine')
            ->get();

        return view('student.fines', compact('fines'));
    }



}