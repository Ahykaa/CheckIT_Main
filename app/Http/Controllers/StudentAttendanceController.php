<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Fine;
use Illuminate\Support\Carbon;
use DB;
use DateTime;
use DateTimeZone;

class StudentAttendanceController extends Controller
{
    public function index()
    {


        // return view('student.fines');
    }

    public function insertIn(Request $request, $eventId)
    {
        $upcomingEvents = [];
        $ongoingEvent = [];
        $recentEvents = [];
        $currentDateTime = Carbon::now();

        $event = Event::find($eventId);
        $status = '';
        $eventName = '';
        $eventDate = '';
        $eventTimeStart = '';
        $eventTimeEnd = '';

        if ($event) {
            $eventTimeStart = new DateTime($event->eventTimeStart, new DateTimeZone('Asia/Manila'));
            $eventTimeEnd = new DateTime($event->eventTimeEnd, new DateTimeZone('Asia/Manila'));
            $currentTime = new DateTime('now', new DateTimeZone('Asia/Manila'));

            $courses = Course::all();
            if ($currentTime->getTimestamp() < $eventTimeStart->getTimestamp()) {
                $status = 'Attendance is Unavailable.';
            } elseif ($currentTime->getTimestamp() <= $eventTimeEnd->getTimestamp()) {
                // Check if the user has already recorded their time-in
                $existingAttendance = Attendance::where('studentId', Auth::user()->idNum)
                    ->where('eventId', $eventId)
                    ->first();

                if ($existingAttendance) {
                    // User has already recorded their time-in
                    $status = 'You have already recorded your time-in.';
                } else {
                    // Check if the user is more than 15 minutes late
                    $timeDifference = $eventTimeStart->getTimestamp() - $currentTime->getTimestamp();
                    $lateMinutes = round($timeDifference / 60);
                    if ($lateMinutes > 15) {
                        $status = 'You are more than 15 minutes late. Time-in is not allowed.';
                    } else {
                        // Save the data and prompt "Time In Successfully"
                        $attendance = new Attendance();
                        $attendance->studentId = Auth::user()->idNum;
                        $attendance->timeIn = $currentTime->format('H:i');
                        $attendance->eventId = $eventId;
                        $attendance->save();

                        $fine = new Fine();
                        $fine->studentId = Auth::user()->id;
                        $fine->eventId = $eventId;
                        $fine->timeIn = $currentTime->format('H:i');
                        $fine->totalFine = 25; // Assuming totalFine is calculated later
                        $fine->fineStatus = 'Half-day'; // Assuming fineStatus is updated later
                        $fine->save();

                        $status = 'Time In Successfully.';
                    }
                }
            }
            // Pass the updated data to the view
            return redirect()->route('student.dashboard')->with('status', $status);
        }
    }


    public function insertOut(Request $request, $eventId)
    {
        $user = Auth::user();
        $ldate = new DateTime('now', new DateTimeZone('Asia/Manila'));
        $status = '';
        $eventName = '';
        $eventDate = '';
        $eventTimeStart = '';
        $eventTimeEnd = '';

        if ($eventId && $user) {
            $event = Event::find($eventId);

            if ($event) {
                $currentTime = new DateTime();
                $eventTimeStart = DateTime::createFromFormat('H:i:s', $event->eventTimeStart);
                $eventTimeEnd = DateTime::createFromFormat('H:i:s', $event->eventTimeEnd);

                $courses = Course::all();
                $timezone = new DateTimeZone(config('app.timezone'));
                $currentTime->setTimezone($timezone);
                $eventTimeStart->setTimezone($timezone);
                $eventTimeEnd->setTimezone($timezone);

                if ($currentTime >= $eventTimeStart && $currentTime <= $eventTimeEnd) {
                    $attendance = Attendance::where('studentId', $user->idNum)
                        ->where('eventId', $eventId)
                        ->whereNotNull('timeIn')
                        ->first();

                    if ($attendance) {
                        if ($attendance->timeOut === null) {
                            $attendance->timeOut = $ldate->format('Y-m-d H:i:s');
                            $attendance->save();

                            // Update the associated fine record
                            $fine = Fine::where('studentId', $user->id)
                                ->where('eventId', $eventId)
                                ->first();

                            if ($fine) {
                                $fine->timeOut = $ldate->format('H:i');
                                $fine->totalFine = 0; // Assuming totalFine is calculated later
                                $fine->fineStatus = 'Present'; // Assuming fineStatus is updated later
                                $fine->save();
                            }

                            $status = 'Successfully Signed Out';
                        } else {
                            $status = 'Already Signed Out';
                        }
                    } else {
                        $status = 'Not Signed In';
                    }
                } else {
                    $status = 'Attendance is Unavailable';
                }

                $eventName = $event->eventName;
                $eventDate = $event->eventDate;
                $eventTimeStart = $eventTimeStart->format('h:i A');
                $eventTimeEnd = $eventTimeEnd->format('h:i A');
            }
        }

        return redirect()->route('student.dashboard')->with('status', $status);
    }


}