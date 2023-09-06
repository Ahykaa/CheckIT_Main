<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $events = DB::table('events')->get();
        return view('event.indexEvent')->with('events', $events);
    }

    public function create(Request $request)
    {
        $request->validate([
            'eventName' => 'required',
            'eventVenue' => 'required',
            'eventDate' => 'required|date_format:m/d/Y',
            'eventTimeStart' => 'required',
            'eventTimeEnd' => 'required'
        ]);

        $eventDate = \DateTime::createFromFormat('m/d/Y', $request->input('eventDate'))->format('Y-m-d');
        $eventTimeStart = \DateTime::createFromFormat('h:i A', $request->input('eventTimeStart'))->format('H:i:s');
        $eventTimeEnd = \DateTime::createFromFormat('h:i A', $request->input('eventTimeEnd'))->format('H:i:s');

        DB::table('events')->insert([
            'eventName' => $request->input('eventName'),
            'eventVenue' => $request->input('eventVenue'),
            'eventDate' => $eventDate,
            'eventTimeStart' => $eventTimeStart,
            'eventTimeEnd' => $eventTimeEnd,
        ]);

        return redirect()->route('event')->with('success', 'Event Added Successfully!')->with('form', 'event');
    }

}
