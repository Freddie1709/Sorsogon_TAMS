<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establishment;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing');
    }

    public function about()
    {
        return view('about');
    }

    public function events()
    {
        $establishments = Establishment::where('status', 'Accredited')->paginate(12);

        $municipalities = Establishment::select(\DB::raw("municipality as municipalities"))
                                    ->groupBy('municipalities')
                                    ->orderBy('municipalities', 'asc')
                                    ->pluck('municipalities');

        $statuses = Establishment::select(\DB::raw("status as statuses"))
                                    ->groupBy('statuses')
                                    ->orderBy('statuses', 'asc')
                                    ->pluck('statuses');

        return view('events', compact('establishments', 'municipalities', 'statuses'));
    }

    public function spots()
    {
        return view('spots');
    }

    public function establishments()
    {
        $establishments = Establishment::where('status', 'Accredited')->paginate(12);

        $municipalities = Establishment::select(\DB::raw("municipality as municipalities"))
                                    ->groupBy('municipalities')
                                    ->orderBy('municipalities', 'asc')
                                    ->pluck('municipalities');

        $statuses = Establishment::select(\DB::raw("status as statuses"))
                                    ->groupBy('statuses')
                                    ->orderBy('statuses', 'asc')
                                    ->pluck('statuses');

        return view('establishments', compact('establishments', 'municipalities', 'statuses'));
    }
}
