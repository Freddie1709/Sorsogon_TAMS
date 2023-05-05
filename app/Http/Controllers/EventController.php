<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HotelEvent;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;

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

    public function hotel_event_index()
    {
        if(Auth::user()->hasRole('manager')) {
            $establishments = Establishment::where('manager', Auth::user()->id)->get();
            $events = HotelEvent::where('manager', Auth::user()->id)->get();

        } else {
            $establishments = Establishment::where('owner_id', Auth::user()->id)->get();
            $events = HotelEvent::where('owner_id', Auth::user()->id)->get();
        }

        return view('portal.owner.events.index', compact('events', 'establishments'));
    }

    public function hotel_event_add(Request $request)
    {
        $file = $request->file('cover_photo');
        $name = $file->getClientOriginalName();
        $file->move('images/uploads/events', $name);
        $image = $name;

        HotelEvent::create( [
            'cover_photo' => $image,
            'event_name' => $request->input('event_name'),
            'hotel_id' => $request->input('hotel'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'desc' => $request->input('desc'),

            'manager' => $request->input('manager'),
            'owner_id' => $request->input('owner')
        ]);

        return redirect()->route('hotel.events')->with('message', 'Event added successfully!');
    }

}
