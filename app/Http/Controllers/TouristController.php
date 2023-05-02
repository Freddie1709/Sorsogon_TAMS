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

            $tourists = Tourist::with('establishments')->where('municipality', $municipality)->get();

        } else {
            $tourists = Tourist::all();
        }

        return view('portal.admin.tourists.index', compact('tourists'));
    }

    public function arrived()
    {
        if(Auth::user()->hasRole('manager')) {
            $establishments = Establishment::where('manager', Auth::user()->id)
                                        ->where('verified', 1)
                                        ->get();

            $tourists = Tourist::with('establishments')->where('manager', Auth::user()->id)->get();

        } else {
            $establishments = Establishment::where('owner_id', Auth::user()->id)
                                        ->where('verified', 1)
                                        ->get();

            $tourists = Tourist::with('establishments')->where('owner_id', Auth::user()->id)->get();
        } 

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
            'id_type' => $request->input('id_type'),
            'id_no' => $request->input('id_number'),
            'email' => $request->input('email'),
            'phone_no' => $request->input('phone_no'),
            'manager' => $request->input('manager'),
            'owner_id' => $request->input('owner'),
            // 'purpose' => $request->input('purpose'),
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

        if ($request->purpose === 'Other') {
            $saveCountry->purpose = $request->other_purpose;
        } else {
            $saveCountry->purpose = $request->purpose;
        }
        
        $saveCountry->save();

        if($request->is_companion){

            $companion_type = $request->companion_type;
            $companion_country = $request->companion_country;
            $companion_continent = $request->companion_continent;
            $companion_other_country = $request->companion_other_country;
            $companion_age = $request->companion_age;
            $companion_id_type = $request->companion_id_type;
            $companion_id_number = $request->companion_id_number;

            $isCompanion = $request->is_companion;

            $companion_name = "Companion of". " " . $request->name;

            for ($l = 0; $l < count($isCompanion); $l++) {
                $datasave = [
                    'name' => $companion_name,
                    'age' => $companion_age[$l],
                    'type' => $companion_type[$l],
                    'continent' => $companion_continent[$l],
                    'hotel' => $request->input('hotel'),
                    'manager' => $request->input('manager'),
                    'owner_id' => $request->input('owner'),
                    'id_type' => $companion_id_type[$l],
                    'id_no' => $companion_id_number[$l],
                    // 'email' => $request->input('email'),
                    // 'phone_no' => $request->input('phone_no'),
                    'purpose' => $request->input('purpose'),
                    'companion_of' => $tourist->id,
                    'check_in' => $request->input('check_in'),
                    'check_in_time' => $request->input('check_in_time'),
                    'municipality' => $request->input('municipality'),
                    'created' => Carbon::now(),
                ];

                $companion = Tourist::create($datasave);

                // dd($companion);
                
                $saveCompanionCountry = Tourist::findOrFail($companion->id);

                if ($request->companion_country[$l] === 'Others and Unspecified') {
                    $saveCompanionCountry->country = $request->companion_other_country[$l];
                } else {
                    $saveCompanionCountry->country = $request->companion_country[$l];
                }
                
                $saveCompanionCountry->save();
            }
        }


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
