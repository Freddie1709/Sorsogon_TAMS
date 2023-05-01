<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Hotspot;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    
    public function dashboard()
    {
        if (Auth::user()->hasRole(['hotelOwner','manager'])) {
            return redirect()->route('my-hotel');
        } else {
            $getdate = Carbon::now();
            $yearNow = Carbon::now()->year;
            $month = $getdate->format("F");
            $day = Carbon::now()->day;
            
            if(Auth::user()->hasRole('tourismOfficer'))
            {
                $municipality = Auth::user()->municipality;

                $countEstablishments = Establishment::where('municipality', $municipality)->count();

                $countDaily = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->where(DB::raw("DAY(created)"), "=", $day)
                                        ->where('municipality', $municipality)
                                        ->count();

                $countMonthly = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->where('municipality', $municipality)
                                        ->count();


                $countEvents = Event::where('municipality', $municipality)->count();   
                
                $countHotpots = Hotspot::where('municipality', $municipality)->count();

                // Chart

                // Accredited

                $accredited = Establishment::select(\DB::raw("COUNT(*) as count"), \DB::raw("status as status"), \DB::raw("max(created_at) as created_At"))
                                ->where(DB::raw("status"), "=", "Accredited")
                                ->where('municipality', $municipality)
                                ->groupBy('status')
                                ->orderBy('created_At')
                                ->get();

                $accreditedArray = [];

                foreach ($accredited as $accredited_data) {
                    $accreditedArray['label'][] = $accredited_data->status;
                    $accreditedArray['data'][] = (int) $accredited_data->count;
                }

                $accreditedArray['chart_data'] = json_encode($accreditedArray);

                // Non Accredited

                $nonaccredited = Establishment::select(\DB::raw("COUNT(*) as count"), \DB::raw("status as status"), \DB::raw("max(created_at) as created_At"))
                                ->where(DB::raw("status"), "=", "Non-Accredited")
                                ->where('municipality', $municipality)
                                ->groupBy('status')
                                ->orderBy('created_At')
                                ->get();

                $nonaccreditedArray = [];

                foreach ($nonaccredited as $nonaccredited_data) {
                    $nonaccreditedArray['label'][] = $nonaccredited_data->status;
                    $nonaccreditedArray['data'][] = (int) $nonaccredited_data->count;
                }

                $nonaccreditedArray['chart_data'] = json_encode($nonaccreditedArray);

            } else {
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

                // Chart

                // Accredited

                $accredited = Establishment::select(\DB::raw("COUNT(*) as count"), \DB::raw("status as status"), \DB::raw("max(created_at) as created_At"))
                                ->where(DB::raw("status"), "=", "Accredited")
                                ->groupBy('status')
                                ->orderBy('created_At')
                                ->get();

                $accreditedArray = [];

                foreach ($accredited as $accredited_data) {
                    $accreditedArray['label'][] = $accredited_data->status;
                    $accreditedArray['data'][] = (int) $accredited_data->count;
                }

                $accreditedArray['chart_data'] = json_encode($accreditedArray);

                // Non Accredited

                $nonaccredited = Establishment::select(\DB::raw("COUNT(*) as count"), \DB::raw("status as status"), \DB::raw("max(created_at) as created_At"))
                                ->where(DB::raw("status"), "=", "Non-Accredited")
                                ->groupBy('status')
                                ->orderBy('created_At')
                                ->get();

                $nonaccreditedArray = [];

                foreach ($nonaccredited as $nonaccredited_data) {
                    $nonaccreditedArray['label'][] = $nonaccredited_data->status;
                    $nonaccreditedArray['data'][] = (int) $nonaccredited_data->count;
                }

                $nonaccreditedArray['chart_data'] = json_encode($nonaccreditedArray);
            }

            return view('portal.admin.dashboard', ['accredited' => $accreditedArray, 'nonaccredited' => $nonaccreditedArray], compact('countEstablishments', 'countDaily', 'countMonthly', 'countEvents', 'countHotpots'));
        }
        
    }

}
