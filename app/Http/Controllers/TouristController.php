<?php

namespace App\Http\Controllers;

use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;

class TouristController extends Controller
{
    
    public function tourists()
    {
        return view('portal.admin.tourists.index');
    }

    public function arrived()
    {
        $establishments = Establishment::where('owner_id', Auth::user()->id)->get();

        if($establishments) {
            foreach ($establishments as $establishment) {
                $tourists = Tourist::where('hotel', $establishment->id)->get();
            } 
        } 
        
        return view('portal.owner.tourist.index', compact('establishments', 'tourists'));
    }

    public function add(Request $request)
    {
        Tourist::create( [
            'name' => $request->input('name'),
            'age' => $request->input('age'),
            'nationality' => $request->input('nationality'),
            'hotel' => $request->input('hotel'),
            'purpose' => $request->input('purpose'),
            'check_in' => $request->input('check_in'),
            'check_in_time' => $request->input('check_in_time'),
            'check_out' => $request->input('check_out'),
            'check_out_time' => $request->input('check_out_time'),
            'days' => '3 days'
        ]);

        return redirect()->route('arrived-tourists')->with('message', 'Tourist added successfully!');
    }

}
