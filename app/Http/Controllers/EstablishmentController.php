<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;

class EstablishmentController extends Controller
{
    
    public function establishments()
    {
        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $acc_establishments = Establishment::where('status', 'Accredited')->where('municipality', $municipality)->get();
            $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->where('municipality', $municipality)->get();

        } else {
            $acc_establishments = Establishment::where('status', 'Accredited')->get();
            $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->get();
        }

        return view('portal.admin.establishments.index', compact('acc_establishments', 'non_acc_establishments'));
    }

    public function myHotel()
    {
        $establishments = Establishment::where('owner_id', Auth::user()->id)->get();

        return view('portal.owner.hotel.index', compact('establishments'));
    }

    public function add(Request $request)
    {
        if($request->file('logo')) {
            $file = $request->file('logo');
            $name = $file->getClientOriginalName();
            $file->move('images/uploads/events', $name);
            $image = $name;
        } else {
            $image = '';
        }

        Establishment::create( [
            'logo' => $image,
            'owner_id' => $request->input('owner_id'),
            'hotel_name' => $request->input('hotel_name'),
            'address' => $request->input('address'),
            'municipality' => $request->input('municipality'),
            'province' => $request->input('province'),
            'est_date' => $request->input('est_date'),
            'rooms' => $request->input('rooms'),
            'license_no' => $request->input('license_no'),
            'desc' => $request->input('desc'),
            'status' => $request->input('status'),
        ]);

        return redirect()->route('my-hotel')->with('message', 'Hotel added successfully!');
    }

    public function getTourists($id)
    {
        $getTourist = Tourist::where('hotel', $id)->get();

        $tourists = [];

        foreach ($getTourist as $data) {
            $tourists[] = $data;
        }

        return response()->json(['data' => $tourists]);
    }

    public function getInfo($id)
    {
        $data = Establishment::findOrFail($id);
        $owner = User::findOrFail($data->owner_id);

        return response()->json(['data' => $data, 'owner' => $owner]);
    }

    public function verify($id)
    {
        $data = Establishment::findOrFail($id);
        $data->verified = 1;
        $data->save();

        return redirect()->route('establishments')->with('message', 'Hotel approved!');
    }

}
