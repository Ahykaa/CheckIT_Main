<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Fine;
use App\Models\User;
use Auth;
use DB;

class FineController extends Controller
{
    public function index()
    {
        $fines = DB::table('fines')
            ->join('users', 'fines.studentId', '=', 'users.id')
            ->join('events', 'fines.eventId', '=', 'events.id')
            ->select('users.firstName', 'users.lastName', 'events.eventName', 'fines.totalFine', 'fines.fineStatus')
            ->get();

        return view('fines.indexFines', compact('fines'));
    }
    public function store()
    {
        // Get all users with the role "student"
    $students = User::where('role', 'student')->get();

    foreach ($students as $student) {
        // Check attendance for each event
        $events = Event::all();

        foreach ($events as $event) {
            $attendance = Attendance::where('studentId', $student->id)
                ->where('eventId', $event->id)
                ->first();

            if (!$attendance) {
                // Check if the fine record already exists
                $existingFine = Fine::where('studentId', $student->id)
                    ->where('eventId', $event->id)
                    ->exists();

                if (!$existingFine) {
                    // Create a fine record
                    $fine = new Fine();
                    $fine->studentId = $student->id;
                    $fine->eventId = $event->id;
                    $fine->timeIn = '00:00:00';
                    $fine->timeOut = '00:00:00';
                    $fine->totalFine = 50;
                    $fine->fineStatus = 'absent';
                    $fine->save();
                }
            }
        }
    }
    
    return redirect()->route('fines');
    }


}