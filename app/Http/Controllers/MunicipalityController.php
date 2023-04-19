<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Hotspot;
use Illuminate\Http\Request;
use App\Models\Establishment;

class MunicipalityController extends Controller
{
    public function sorsogon_city()
    {
        $events = Event::where('municipality', 'Sorsogon City')->get();
        $hotspots = Hotspot::where('municipality', 'Sorsogon City')->get();
        $establishments = Establishment::where('municipality', 'Sorsogon City')->paginate(8);

        $municipality = "Sorsogon City";

        return view('municipality.sorsogoncity', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function donsol()
    {
        $events = Event::where('municipality', 'Donsol')->get();
        $hotspots = Hotspot::where('municipality', 'Donsol')->get();
        $establishments = Establishment::where('municipality', 'Donsol')->paginate(8);

        $municipality = "Donsol";

        return view('municipality.donsol', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function pilar()
    {
        $events = Event::where('municipality', 'Pilar')->get();
        $hotspots = Hotspot::where('municipality', 'Pilar')->get();
        $establishments = Establishment::where('municipality', 'Pilar')->paginate(8);

        $municipality = "Pilar";

        return view('municipality.pilar', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function castilla()
    {
        $events = Event::where('municipality', 'Castilla')->get();
        $hotspots = Hotspot::where('municipality', 'Castilla')->get();
        $establishments = Establishment::where('municipality', 'Castilla')->paginate(8);

        $municipality = "Castilla";

        return view('municipality.castilla', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function gubat()
    {
        $events = Event::where('municipality', 'Gubat')->get();
        $hotspots = Hotspot::where('municipality', 'Gubat')->get();
        $establishments = Establishment::where('municipality', 'Gubat')->paginate(8);

        $municipality = "Gubat";

        return view('municipality.gubat', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function barcelona()
    {
        $events = Event::where('municipality', 'Barcelona')->get();
        $hotspots = Hotspot::where('municipality', 'Barcelona')->get();
        $establishments = Establishment::where('municipality', 'Barcelona')->paginate(8);

        $municipality = "Barcelona";

        return view('municipality.barcelona', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function bulusan()
    {
        $events = Event::where('municipality', 'Bulusan')->get();
        $hotspots = Hotspot::where('municipality', 'Bulusan')->get();
        $establishments = Establishment::where('municipality', 'Bulusan')->paginate(8);

        $municipality = "Bulusan";

        return view('municipality.bulusan', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function sta_magdalena()
    {
        $events = Event::where('municipality', 'Santa Magdalena')->get();
        $hotspots = Hotspot::where('municipality', 'Santa Magdalena')->get();
        $establishments = Establishment::where('municipality', 'Santa Magdalena')->paginate(8);

        $municipality = "Santa Magdalena";

        return view('municipality.stamagdalena', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function matnog()
    {
        $events = Event::where('municipality', 'Matnog')->get();
        $hotspots = Hotspot::where('municipality', 'Matnog')->get();
        $establishments = Establishment::where('municipality', 'Matnog')->paginate(8);

        $municipality = "Matnog";

        return view('municipality.matnog', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function bulan()
    {
        $events = Event::where('municipality', 'Bulan')->get();
        $hotspots = Hotspot::where('municipality', 'Bulan')->get();
        $establishments = Establishment::where('municipality', 'Bulan')->paginate(8);

        $municipality = "Bulan";

        return view('municipality.bulan', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function irosin()
    {
        $events = Event::where('municipality', 'Irosin')->get();
        $hotspots = Hotspot::where('municipality', 'Irosin')->get();
        $establishments = Establishment::where('municipality', 'Irosin')->paginate(8);

        $municipality = "Irosin";

        return view('municipality.irosin', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function casiguran()
    {
        $events = Event::where('municipality', 'Casiguran')->get();
        $hotspots = Hotspot::where('municipality', 'Casiguran')->get();
        $establishments = Establishment::where('municipality', 'Casiguran')->paginate(8);

        $municipality = "Casiguran";

        return view('municipality.casiguran', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function juban()
    {
        $events = Event::where('municipality', 'Juban')->get();
        $hotspots = Hotspot::where('municipality', 'Juban')->get();
        $establishments = Establishment::where('municipality', 'Juban')->paginate(8);

        $municipality = "Juban";

        return view('municipality.juban', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function magallanes()
    {
        $events = Event::where('municipality', 'Magallanes')->get();
        $hotspots = Hotspot::where('municipality', 'Magallanes')->get();
        $establishments = Establishment::where('municipality', 'Magallanes')->paginate(8);

        $municipality = "Magallanes";

        return view('municipality.magallanes', compact('events', 'hotspots', 'establishments', 'municipality'));
    }

    public function prieto_diaz()
    {
        $events = Event::where('municipality', 'Prieto Diaz')->get();
        $hotspots = Hotspot::where('municipality', 'Prieto Diaz')->get();
        $establishments = Establishment::where('municipality', 'Prieto Diaz')->paginate(8);

        $municipality = "Prieto Diaz";

        return view('municipality.prietodiaz', compact('events', 'hotspots', 'establishments', 'municipality'));
    }
}
