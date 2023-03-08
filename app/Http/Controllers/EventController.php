<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    
    public function index()
    {
        $events = Event::all();
        return view('portal.admin.events.index', compact('events'));
    }

    public function add(Request $request)
    {
        $file = $request->file('cover_photo');
        $name = $file->getClientOriginalName();
        $file->move('images/uploads/events', $name);
        $image = $name;

        Event::create( [
            'cover_photo' => $image,
            'event_name' => $request->input('event_name'),
            'municipality' => $request->input('municipality'),
            'province' => $request->input('province'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'desc' => $request->input('desc')
        ]);

        return redirect()->route('events')->with('message', 'Event added successfully!');
    }

}
