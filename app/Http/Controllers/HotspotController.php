<?php

namespace App\Http\Controllers;

use App\Models\Hotspot;
use Illuminate\Http\Request;

class HotspotController extends Controller
{
    
    public function index()
    {
        $hotspots = Hotspot::all();

        return view('portal.admin.hotspots.index', compact('hotspots'));
    }

    public function add(Request $request)
    {
        $file = $request->file('cover_photo');
        $name = $file->getClientOriginalName();
        $file->move('images/uploads/hotspots', $name);
        $image = $name;

        Hotspot::create( [
            'cover_photo' => $image,
            'name' => $request->input('location_name'),
            'address' => $request->input('address'),
            'municipality' => $request->input('municipality'),
            'province' => $request->input('province'),
            'desc' => $request->input('desc')
        ]);

        return redirect()->route('hotspots')->with('message', 'Tourist Spot added successfully!');
    }

}
