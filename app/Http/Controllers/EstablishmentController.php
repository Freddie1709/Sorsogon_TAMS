<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EstablishmentController extends Controller
{
    
    public function establishments_acc()
    {
        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $acc_establishments = Establishment::where('status', 'Accredited')->where('municipality', $municipality)->get();
            // $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->where('municipality', $municipality)->get();

        } else {
            $acc_establishments = Establishment::where('status', 'Accredited')->paginate(10);
            // $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->paginate(10);
        }

        return view('portal.admin.establishments.acc', compact('acc_establishments'));
    }

    public function establishments_n_acc()
    {
        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            // $acc_establishments = Establishment::where('status', 'Accredited')->where('municipality', $municipality)->get();
            $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->where('municipality', $municipality)->get();

        } else {
            // $acc_establishments = Establishment::where('status', 'Accredited')->paginate(10);
            $non_acc_establishments = Establishment::where('status', 'Non-Accredited')->paginate(10);
        }

        return view('portal.admin.establishments.non-acc', compact('non_acc_establishments'));
    }

    public function myHotel()
    {
        if(Auth::user()->hasRole('manager')) {
            $establishments = Establishment::where('manager', Auth::user()->id)->get();
            return view('portal.owner.hotel.index', compact('establishments'));

        } else if(Auth::user()->hasRole('hotelOwner')) {
            $establishments = Establishment::where('owner_id', Auth::user()->id)->get();
            return view('portal.owner.hotel.index', compact('establishments'));

        } else {
            return redirect()->route('overview');
        }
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
        // $owner = User::findOrFail($data->owner_id);

        return response()->json(['data' => $data]);
    }

    public function verify($id)
    {
        $data = Establishment::findOrFail($id);
        $data->verified = 1;
        $data->save();

        return redirect()->route('establishments')->with('message', 'Hotel approved!');
    }

    public function managers()
    {
        $establishments = Establishment::where('owner_id', Auth::user()->id)->get();

        // $managers = Establishment::where('owner_id', Auth::user()->id)->get();

        return view('portal.owner.manager.index', compact('establishments'));
    }

    public function managers_add(Request $request)
    {
        // dd($request);
        
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users',
        //     'password' => 'required|string|min:8|confirmed',
        //     'contact_no' => 'required', 'string',
        // ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'contact_no' => $request->contact_no,
            'position' => "Manager",
            'assigned_hotel' => $request->hotel,
        ]);

        $user->attachRole('4');

        $hotel = Establishment::findOrFail($request->hotel);
        $hotel->manager = $user->id;
        $hotel->save();

        return redirect()->route('managers')->with('message', 'Manager added successfully!');
    }

}
