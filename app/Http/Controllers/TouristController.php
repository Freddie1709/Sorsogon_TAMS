<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Country;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TouristController extends Controller
{
    
    public function tourists()
    {
        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;
            $hotels = Establishment::where('municipality', $municipality)->get(); 

            foreach ($hotels as $hotel) 
            {
                $tourists = Tourist::where('hotel', $hotel->id)->get();
            }

        } else {
            $tourists = Tourist::all();
        }

        return view('portal.admin.tourists.index', compact('tourists'));
    }

    public function arrived()
    {
        $establishments = Establishment::where('owner_id', Auth::user()->id)->get();

        $tourists = Tourist::with('establishments')->get(); 

        $countries = Country::all(); 
        
        return view('portal.owner.tourist.index', compact('establishments', 'tourists', 'countries'));
    }

    public function add(Request $request)
    {
        $tourist = Tourist::create( [
            'name' => $request->input('name'),
            'age' => $request->input('age'),
            'type' => $request->input('type'),
            'continent' => $request->input('continent'),
            'hotel' => $request->input('hotel'),
            'email' => $request->input('email'),
            'phone_no' => $request->input('phone_no'),
            'purpose' => $request->input('purpose'),
            'check_in' => $request->input('check_in'),
            'check_in_time' => $request->input('check_in_time'),
            'municipality' => $request->input('municipality'),
            'created' => Carbon::now(),
            // 'check_out' => $request->input('check_out'),
            // 'check_out_time' => $request->input('check_out_time'),
            // 'days' => '3 days'
        ]);

        $saveCountry = Tourist::findOrFail($tourist->id);

        if ($request->country === 'Others and Unspecified') {
            $saveCountry->country = $request->other_country;
        } else {
            $saveCountry->country = $request->country;
        }
        
        $saveCountry->save();

        return redirect()->route('arrived-tourists')->with('message', 'Tourist added successfully!');
    }

    public function checkout(Request $request)
    {
        $data = Tourist::findOrFail($request->ref_id);
        
        $checkin = Carbon::parse($request->ref_checkin." ".$request->ref_check_in_time);
        $checkout = Carbon::parse($request->check_out." ".$request->check_out_time);

        $diff = $checkin->diffInDays($checkout);

        $days = $diff . " day/s";

        $data->check_out = $request->check_out;
        $data->check_out_time = $request->check_out_time;
        $data->days = $days;
        $data->save();


        return redirect()->route('arrived-tourists')->with('message', 'Tourist checked out!');
    }

    public function getData($id)
    {
        $data = Tourist::findOrFail($id);
        $checkin = $data->check_in;
        $checkin_time = $data->check_in_time;
        $t_id = $data->id;

        return response()->json(['checkin' => $checkin, 't_id' => $t_id, 'checkin_time' => $checkin_time]);
    }

}
