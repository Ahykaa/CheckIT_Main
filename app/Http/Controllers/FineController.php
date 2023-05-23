<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use DB;

class FineController extends Controller
{
    public function index()
    {
        $events = DB::table('events')->get();

        $attendeesCounts = [];
        $totalFines = $this->totalFines(); // Calculate total fines

        foreach ($events as $event) {
            $eventId = $event->id;
            $attendeesCount = DB::table('attendances')
                ->where('eventId', $eventId)
                ->count();
            $attendeesCounts[$eventId] = $attendeesCount;
        }

        return view('fines.indexFines', compact('events', 'attendeesCounts', 'totalFines'));
    }

    public function totalFines()
    {
        $attendances = Attendance::select('eventId', 'studentId', 'timeIn', 'timeOut')->get();

        $totalFines = [];

        foreach ($attendances as $attendance) {
            $eventId = $attendance->eventId;
            
            if (!isset($totalFines[$eventId])) {
                $totalFines[$eventId] = 0;
            }

            if ($attendance->timeIn === null) {
                $totalFines[$eventId] += 25; // Add penalty for no timeIn
            }
            
            if ($attendance->timeOut === null) {
                $totalFines[$eventId] += 25; // Add penalty for no timeOut
            }
        }

        return $totalFines;
    }

}
