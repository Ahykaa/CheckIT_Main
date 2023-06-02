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
        $fines = DB::table('fines')
            ->join('users', 'fines.studentId', '=', 'users.id')
            ->join('events', 'fines.eventId', '=', 'events.id')
            ->select('users.firstName', 'users.lastName', 'events.eventName', 'fines.fineStatus')
            ->get();

        return view('fines.indexFines', compact('fines'));
    }
    public function store()
    {
        $events = Event::all();
        foreach ($events as $event) {
            $currentTime = now();
            $eventTimeEnd = $event->eventDateTimeEnd();

            if ($currentTime > $eventTimeEnd) {
                $attendances = Attendance::where('eventId', $event->id)->get();

                foreach ($attendances as $attendance) {
                    $fine = Fine::where('studentId', $attendance->studentId)
                        ->where('eventId', $attendance->eventId)
                        ->first();

                    if (!$fine) {
                        $fine = new Fine();
                        $fine->studentId = $attendance->studentId;
                        $fine->eventId = $attendance->eventId;
                        $fine->timeIn = $attendance->timeIn;
                        $fine->timeOut = $attendance->timeOut;
                        $fine->totalFine = 0; // Assuming totalFine is calculated later
                    }

                    if (!$attendance->timeOut) {
                        $attendance->timeOut = $eventTimeEnd;
                        $fine->timeOut = $eventTimeEnd;
                        $fine->totalFine = 50;
                        // $fine->totalFine = calculateFine($attendance, $event); // Implement your own fine calculation logic
                    }

                    $fine->fineStatus = 'Absent';
                    $fine->save();
                    $attendance->save();
                }
            }
        }

        return redirect()->route('fines.indexFines');
    }

}