<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\Tourist;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // $yearNow = Carbon::now()->year;
        $yearNow = '2022';

        $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->count();

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');
        
        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->monthname;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.index',['touristData' => $touristDataArray], compact('years', 'countByYear', 'yearNow'));
    }

    public function region()
    {
        // $yearNow = Carbon::now()->year;
        $yearNow = '2022';

        $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->count();

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');
        
        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->groupBy('regions')
                            ->orderBy('regions')
                            ->get();

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->regions;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.region',['touristData' => $touristDataArray], compact('years', 'countByYear', 'yearNow'));
    }

    public function type()
    {
        // $yearNow = Carbon::now()->year;
        $yearNow = '2022';

        $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->count();

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');
        
        // Domestic

        $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("type"), "=", "Domestic")
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();

        $touristDomesticArray = [];

        foreach ($touristDomestic as $data) {
            $touristDomesticArray['label'][] = $data->monthname;
            $touristDomesticArray['data'][] = (int) $data->count;
        }

        $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);

        // Foreign

        $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("type"), "=", "Foreign")
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();

        $touristForeignArray = [];

        foreach ($touristForeign as $fdata) {
            $touristForeignArray['label'][] = $fdata->monthname;
            $touristForeignArray['data'][] = (int) $fdata->count;
        }

        $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
        
        return view('portal.admin.reports.type',['touristDomestic' => $touristDomesticArray, 'touristForeign' => $touristForeignArray], compact('years', 'countByYear', 'yearNow'));
    }
}
