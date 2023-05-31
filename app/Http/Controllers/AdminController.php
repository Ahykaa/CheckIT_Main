<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Carbon;

class AdminController extends Controller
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

        return view('admin.dashboard', compact('upcomingEvents', 'ongoingEvent', 'recentEvents', 'users', 'currentDateTime'))->with('json', $data);
    }

}