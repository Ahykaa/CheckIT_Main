<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Fine;
use Auth;
use DB;

class FineController extends Controller
{
    public function index()
    {
        $events = Event::all();

        $attendeesCounts = [];

        foreach ($events as $event) {
            $eventId = $event->id;
            $attendeesCount = Attendance::where('eventId', $eventId)->count();
            $attendeesCounts[$eventId] = $attendeesCount;
        }

        // Retrieve fines related to each event
        $fines = Fine::join('events', 'fines.eventId', '=', 'events.id')
            ->select('events.*', 'fines.*')
            ->get();

        return view('fines.indexFines', compact('events', 'attendeesCounts', 'fines'));
    }

    public function store(Request $request, $eventId)
    {
        $attendance = Attendance::where('studentId', Auth::user()->idNum)
            ->where('eventId', $eventId)
            ->first();

        if ($attendance) {
            $fine = new Fine();
            $fine->studentId = $attendance->studentId;
            $fine->eventId = $attendance->eventId;
            $fine->timeIn = $attendance->timeIn;
            $fine->timeOut = 0;
            $fine->totalFine = 0;
            $fine->fineStatus = 'Absent';
            $fine->save();

            // Rest of the code...
        } else {
            // Handle the case when the attendance does not exist for the specified student and event
            // You can throw an exception, redirect back with an error message, or handle it as per your application's requirements.
        }

        return redirect()->route('student.dashboard');
    }
}
