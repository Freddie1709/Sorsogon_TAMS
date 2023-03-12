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

        $continents = Tourist::select(\DB::raw("continent as continents"), \DB::raw("max(created) as created_At"))
                                ->groupBy('continents')
                                ->orderBy('continents')
                                ->pluck('continents');
        
        $types = Tourist::select(\DB::raw("type as types"), \DB::raw("max(created) as created_At"))
                                ->groupBy('types')
                                ->orderBy('types')
                                ->pluck('types');

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');

        $months = Tourist::select(\DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->pluck('monthname');
        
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
        
        return view('portal.admin.reports.index',['touristData' => $touristDataArray], compact('years', 'countByYear', 'yearNow', 'continents', 'types', 'months'));
    }
}
