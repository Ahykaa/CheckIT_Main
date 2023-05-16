<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        return view('event.indexEvent');
    }

    public function create(Request $request)
    {
        $request->validate([
            'eventName' => 'required',
            'eventVenue' => 'required',
            'eventDate' => 'required|date_format:m/d/Y', // Add date format validation
            'eventTime' => 'required'
        ]);
        $eventDate = \DateTime::createFromFormat('m/d/Y', $request->input('eventDate'))->format('Y-m-d');
        $eventTime = \DateTime::createFromFormat('h:i A', $request->input('eventTime'))->format('H:i:s');

        DB::table('events')->insert([
            'eventName' => $request->input('eventName'),
            'eventVenue' => $request->input('eventVenue'),
            'eventDate' => $eventDate,
            'eventTime' => $eventTime,
        ]);

        return redirect()->route('event')->with('success', 'Event Added Successfully!')->with('form', 'event');
    }
}
