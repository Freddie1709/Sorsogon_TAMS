<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Hotspot;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    
    public function dashboard()
    {
        $getdate = Carbon::now();
        $yearNow = Carbon::now()->year;
        $month = $getdate->format("F");
        $day = Carbon::now()->day;        
        
        $countEstablishments = Establishment::count();

        $countDaily = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->where(DB::raw("DAY(created)"), "=", $day)
                                ->count();

        $countMonthly = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->count();


       $countEvents = Event::count();   
       
       $countHotpots = Hotspot::count();

        return view('portal.admin.dashboard', compact('countEstablishments', 'countDaily', 'countMonthly', 'countEvents', 'countHotpots'));
    }

}
