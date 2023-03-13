<?php

namespace App\Http\Controllers;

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
        $tourists = Tourist::all();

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
            'purpose' => $request->input('purpose'),
            'check_in' => $request->input('check_in'),
            'check_in_time' => $request->input('check_in_time'),
            'check_out' => $request->input('check_out'),
            'check_out_time' => $request->input('check_out_time'),
            'days' => '3 days'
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

}
