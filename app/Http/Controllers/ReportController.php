<?php

namespace App\Http\Controllers;

use DB;
use Carbon\Carbon;
use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $yearNow = Carbon::now()->year;
        // $yearNow = '2022';

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();
        }
        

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
        $yearNow = Carbon::now()->year;
        // $yearNow = '2022';

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');


        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->groupBy('regions')
                            ->orderBy('regions')
                            ->get();

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->groupBy('regions')
                            ->orderBy('regions')
                            ->get();
        }
        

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
        $yearNow = Carbon::now()->year;
        // $yearNow = '2022';

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->count();

            $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("type"), "=", "Domestic")
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();

            $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                    ->where(DB::raw("type"), "=", "Foreign")
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->groupBy('monthname')
                                    ->orderBy('created_At')
                                    ->get();

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            // ->where(DB::raw("municipality"), "=", $municipality)
                            ->count();

            $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                    ->where(DB::raw("type"), "=", "Domestic")
                                    ->groupBy('monthname')
                                    ->orderBy('created_At')
                                    ->get();

            $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                    ->where(DB::raw("type"), "=", "Foreign")
                                    ->groupBy('monthname')
                                    ->orderBy('created_At')
                                    ->get();
        }

        // Domestic 

        $touristDomesticArray = [];

        foreach ($touristDomestic as $data) {
            $touristDomesticArray['label'][] = $data->monthname;
            $touristDomesticArray['data'][] = (int) $data->count;
        }

        $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);

        // Foreign

        $touristForeignArray = [];

        foreach ($touristForeign as $fdata) {
            $touristForeignArray['label'][] = $fdata->monthname;
            $touristForeignArray['data'][] = (int) $fdata->count;
        }

        $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
        
        return view('portal.admin.reports.type',['touristDomestic' => $touristDomesticArray, 'touristForeign' => $touristForeignArray], compact('years', 'countByYear', 'yearNow'));
    }

    public function monthly()
    {
        $yearNow = Carbon::now()->year;
        $getmonth = Carbon::now();
        $monthNow = $getmonth->format('F');

        $count = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->count();

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("country as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('regions')
                                ->orderBy('created_At')
                                ->get();

        } else {
            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("country as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->groupBy('regions')
                                ->orderBy('created_At')
                                ->get();
        }

        return view('portal.admin.reports.monthly', compact('count', 'monthNow', 'yearNow', 'touristData'));
    }

    public function monthly_region()
    {
        $yearNow = Carbon::now()->year;
        $getmonth = Carbon::now();
        $monthNow = $getmonth->format('F');

        $count = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->count();

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('regions')
                                ->orderBy('created_At')
                                ->get();

        } else {
            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $monthNow)
                                ->groupBy('regions')
                                ->orderBy('created_At')
                                ->get();
        }

        return view('portal.admin.reports.monthly-region', compact('count', 'monthNow', 'yearNow', 'touristData'));
    }

    public function filter_reports(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->where(DB::raw("municipality"), "=", $municipality)
                                        ->count();
                                    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->groupBy('day')
                                    ->orderBy('created_At')
                                    ->get();
    
                 $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->day;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();
    
                $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->monthname;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            }

        } else {

            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->count();
                                    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->groupBy('day')
                                    ->orderBy('created_At')
                                    ->get();
    
                 $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->day;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();
    
                $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->monthname;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            }
        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
        
    }

    public function filter_region(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            if($month) {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->groupBy('regions')
                                    ->orderBy('regions')
                                    ->get();
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->groupBy('regions')
                                    ->orderBy('regions')
                                    ->get();
            }

        } else {
            if($month) {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->groupBy('regions')
                                    ->orderBy('regions')
                                    ->get();
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->groupBy('regions')
                                    ->orderBy('regions')
                                    ->get();
            }
        }
        
        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->regions;
            $touristDataArray['data'][] = (int) $data->count;
        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
    }

    public function filter_type(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->where(DB::raw("municipality"), "=", $municipality)
                                        ->count();
    
                // Domestic
    
                $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                        ->where(DB::raw("type"), "=", "Domestic")
                        ->where(DB::raw("municipality"), "=", $municipality)
                        ->groupBy('day')
                        ->orderBy('created_At')
                        ->get();
    
                $touristDomesticArray = [];
    
                foreach ($touristDomestic as $data) {
                    $touristDomesticArray['label'][] = $data->day;
                    $touristDomesticArray['data'][] = (int) $data->count;
                }
    
                // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);
    
                // Foreign
    
                $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                        ->where(DB::raw("type"), "=", "Foreign")
                        ->where(DB::raw("municipality"), "=", $municipality)
                        ->groupBy('day')
                        ->orderBy('created_At')
                        ->get();
    
                $touristForeignArray = [];
    
                foreach ($touristForeign as $fdata) {
                    $touristForeignArray['label'][] = $fdata->day;
                    $touristForeignArray['data'][] = (int) $fdata->count;
                }
    
                // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
            }  else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->count();
    
                // Domestic
    
                $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("type"), "=", "Domestic")
                        ->where(DB::raw("municipality"), "=", $municipality)
                        ->groupBy('monthname')
                        ->orderBy('created_At')
                        ->get();
    
                $touristDomesticArray = [];
    
                foreach ($touristDomestic as $data) {
                    $touristDomesticArray['label'][] = $data->monthname;
                    $touristDomesticArray['data'][] = (int) $data->count;
                }
    
                // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);
    
                // Foreign
    
                $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("type"), "=", "Foreign")
                        ->where(DB::raw("municipality"), "=", $municipality)
                        ->groupBy('monthname')
                        ->orderBy('created_At')
                        ->get();
    
                $touristForeignArray = [];
    
                foreach ($touristForeign as $fdata) {
                    $touristForeignArray['label'][] = $fdata->monthname;
                    $touristForeignArray['data'][] = (int) $fdata->count;
                }
    
                // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
            }


        } else {
            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->count();
    
                // Domestic
    
                $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                        ->where(DB::raw("type"), "=", "Domestic")
                        ->groupBy('day')
                        ->orderBy('created_At')
                        ->get();
    
                $touristDomesticArray = [];
    
                foreach ($touristDomestic as $data) {
                    $touristDomesticArray['label'][] = $data->day;
                    $touristDomesticArray['data'][] = (int) $data->count;
                }
    
                // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);
    
                // Foreign
    
                $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                        ->where(DB::raw("type"), "=", "Foreign")
                        ->groupBy('day')
                        ->orderBy('created_At')
                        ->get();
    
                $touristForeignArray = [];
    
                foreach ($touristForeign as $fdata) {
                    $touristForeignArray['label'][] = $fdata->day;
                    $touristForeignArray['data'][] = (int) $fdata->count;
                }
    
                // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
            }  else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                // Domestic
    
                $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("type"), "=", "Domestic")
                        ->groupBy('monthname')
                        ->orderBy('created_At')
                        ->get();
    
                $touristDomesticArray = [];
    
                foreach ($touristDomestic as $data) {
                    $touristDomesticArray['label'][] = $data->monthname;
                    $touristDomesticArray['data'][] = (int) $data->count;
                }
    
                // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);
    
                // Foreign
    
                $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $year)
                        ->where(DB::raw("type"), "=", "Foreign")
                        ->groupBy('monthname')
                        ->orderBy('created_At')
                        ->get();
    
                $touristForeignArray = [];
    
                foreach ($touristForeign as $fdata) {
                    $touristForeignArray['label'][] = $fdata->monthname;
                    $touristForeignArray['data'][] = (int) $fdata->count;
                }
    
                // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
            }
        }

        return response()->json(['domestic'=>$touristDomesticArray, 'foreign'=>$touristForeignArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
    }

    public function age()
    {
        $yearNow = Carbon::now()->year;

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At')
                                ->pluck('year');

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->groupBy('age')
                            ->orderBy('age')
                            ->get();

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
                                ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                            ->groupBy('age')
                            ->orderBy('age')
                            ->get();
        }
        

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->age;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.age',['touristData' => $touristDataArray], compact('years', 'countByYear', 'yearNow'));
        
    }

    public function filter_age(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        if(Auth::user()->hasRole('tourismOfficer'))
        {
            $municipality = Auth::user()->municipality;

            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->where(DB::raw("municipality"), "=", $municipality)
                                        ->count();
                                    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->groupBy('age')
                                    ->orderBy('age')
                                    ->get();
    
                 $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->age;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('age')
                                ->orderBy('age')
                                ->get();
    
                $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->age;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            }

        } else {

            if($month){
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                        ->count();
                                    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                                    ->where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->groupBy('age')
                                    ->orderBy('age')
                                    ->get();
    
                 $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->age;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            } else {
                $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                        ->count();
    
                $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->groupBy('age')
                                ->orderBy('age')
                                ->get();
    
                $touristDataArray = [];
    
                foreach ($touristData as $data) {
                    $touristDataArray['label'][] = $data->age;
                    $touristDataArray['data'][] = (int) $data->count;
                }
    
                // $touristDataArray['chart_data'] = json_encode($touristDataArray);
    
            }
        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
        
    }

    
    // Owner Reports

    public function ownerReport()
    {
        $yearNow = Carbon::now()->year;

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At', 'desc')
                                ->pluck('year');

        if(Auth::user()->hasRole('manager')) {
            $hotels = Establishment::where('manager', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();

        } else {
            $hotels = Establishment::where('owner_id', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();
        } 

        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", "0000")
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->monthname;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);

        return view('portal.admin.reports.owner.index',['touristData' => $touristDataArray], compact('years', 'hotels', 'yearNow'));
    }

    public function ownerReportRegion()
    {
        $yearNow = Carbon::now()->year;

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At', 'desc')
                                ->pluck('year');

        if(Auth::user()->hasRole('manager')) {
            $hotels = Establishment::where('manager', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();

        } else {
            $hotels = Establishment::where('owner_id', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();
        } 

        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", "0000")
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();
        

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->regions;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.owner.region',['touristData' => $touristDataArray], compact('years', 'hotels', 'yearNow'));
    }

    public function ownerReportType()
    {
        $yearNow = Carbon::now()->year;
        // $yearNow = '2022';

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At', 'desc')
                                ->pluck('year');

        if(Auth::user()->hasRole('manager')) {
            $hotels = Establishment::where('manager', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();

        } else {
            $hotels = Establishment::where('owner_id', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();
        } 
    
        $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", "0000")
                                ->where(DB::raw("type"), "=", "Domestic")
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();

        $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", "0000")
                                ->where(DB::raw("type"), "=", "Foreign")
                                ->groupBy('monthname')
                                ->orderBy('created_At')
                                ->get();

        // Domestic 

        $touristDomesticArray = [];

        foreach ($touristDomestic as $data) {
            $touristDomesticArray['label'][] = $data->monthname;
            $touristDomesticArray['data'][] = (int) $data->count;
        }

        $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);

        // Foreign

        $touristForeignArray = [];

        foreach ($touristForeign as $fdata) {
            $touristForeignArray['label'][] = $fdata->monthname;
            $touristForeignArray['data'][] = (int) $fdata->count;
        }

        $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
        
        return view('portal.admin.reports.owner.type',['touristDomestic' => $touristDomesticArray, 'touristForeign' => $touristForeignArray], compact('years', 'hotels', 'yearNow'));
    }

    public function ownerReportAge()
    {
        $yearNow = Carbon::now()->year;

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At', 'desc')
                                ->pluck('year');

        if(Auth::user()->hasRole('manager')) {
            $hotels = Establishment::where('manager', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();

        } else {
            $hotels = Establishment::where('owner_id', Auth::user()->id)
                                ->where('verified', 1)                        
                                ->get();
        }            

        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", "0000")
                        ->groupBy('age')
                        ->orderBy('age')
                        ->get();
        

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->age;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.owner.age',['touristData' => $touristDataArray], compact('years', 'hotels', 'yearNow'));
        
    }

    public function filter_ownerReport(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $hotel = $request->hotel;

        if($month){
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();
                                
            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->where(DB::raw("hotel"), "=", $hotel)
                                ->groupBy('day')
                                ->orderBy('created_At')
                                ->get();

             $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->day;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $year)
                            ->where(DB::raw("hotel"), "=", $hotel)
                            ->groupBy('monthname')
                            ->orderBy('created_At')
                            ->get();

            $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->monthname;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        }
            

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
        
    }

    public function filter_ownerReportRegion(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $hotel = $request->hotel;

        if($month) {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->where(DB::raw("hotel"), "=", $hotel)
                                ->groupBy('regions')
                                ->orderBy('regions')
                                ->get();
        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as regions"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("hotel"), "=", $hotel)
                                ->groupBy('regions')
                                ->orderBy('regions')
                                ->get();
        }
        
        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->regions;
            $touristDataArray['data'][] = (int) $data->count;
        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
    }

    public function filter_ownerReportType(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $hotel = $request->hotel;

        if($month){
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();

            // Domestic

            $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                    ->where(DB::raw("YEAR(created)"), "=", $year)
                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                    ->where(DB::raw("hotel"), "=", $hotel)
                    ->where(DB::raw("type"), "=", "Domestic")
                    ->groupBy('day')
                    ->orderBy('created_At')
                    ->get();

            $touristDomesticArray = [];

            foreach ($touristDomestic as $data) {
                $touristDomesticArray['label'][] = $data->day;
                $touristDomesticArray['data'][] = (int) $data->count;
            }

            // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);

            // Foreign

            $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAY(created) as day"), \DB::raw("max(created) as created_At"))
                    ->where(DB::raw("YEAR(created)"), "=", $year)
                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                    ->where(DB::raw("hotel"), "=", $hotel)
                    ->where(DB::raw("type"), "=", "Foreign")
                    ->groupBy('day')
                    ->orderBy('created_At')
                    ->get();

            $touristForeignArray = [];

            foreach ($touristForeign as $fdata) {
                $touristForeignArray['label'][] = $fdata->day;
                $touristForeignArray['data'][] = (int) $fdata->count;
            }

            // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
        }  else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();

            // Domestic

            $touristDomestic = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                    ->where(DB::raw("YEAR(created)"), "=", $year)
                    ->where(DB::raw("hotel"), "=", $hotel)
                    ->where(DB::raw("type"), "=", "Domestic")
                    
                    ->groupBy('monthname')
                    ->orderBy('created_At')
                    ->get();

            $touristDomesticArray = [];

            foreach ($touristDomestic as $data) {
                $touristDomesticArray['label'][] = $data->monthname;
                $touristDomesticArray['data'][] = (int) $data->count;
            }

            // $touristDomesticArray['chart_data'] = json_encode($touristDomesticArray);

            // Foreign

            $touristForeign = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("MONTHNAME(created) as monthname"), \DB::raw("max(created) as created_At"))
                    ->where(DB::raw("YEAR(created)"), "=", $year)
                    ->where(DB::raw("hotel"), "=", $hotel)
                    ->where(DB::raw("type"), "=", "Foreign")
                    ->groupBy('monthname')
                    ->orderBy('created_At')
                    ->get();

            $touristForeignArray = [];

            foreach ($touristForeign as $fdata) {
                $touristForeignArray['label'][] = $fdata->monthname;
                $touristForeignArray['data'][] = (int) $fdata->count;
            }

            // $touristForeignArray['chart_data'] = json_encode($touristForeignArray);
        }

        return response()->json(['domestic'=>$touristDomesticArray, 'foreign'=>$touristForeignArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
    }

    public function filter_ownerReportAge(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $hotel = $request->hotel;

        if($month){
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();
                                
            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->where(DB::raw("hotel"), "=", $hotel)
                                ->groupBy('age')
                                ->orderBy('age')
                                ->get();

             $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->age;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("hotel"), "=", $hotel)
                                    ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("age as age"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $year)
                            ->where(DB::raw("hotel"), "=", $hotel)
                            ->groupBy('age')
                            ->orderBy('age')
                            ->get();

            $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->age;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
        
    }

    public function municipality()
    {
        $yearNow = Carbon::now()->year;
        // $yearNow = '2022';

        $years = Tourist::select(\DB::raw("YEAR(created) as year"), \DB::raw("max(created) as created_At"))
                                ->groupBy('year')
                                ->orderBy('created_At', 'desc')
                                ->pluck('year');

        $municipalities = Tourist::select(\DB::raw("municipality as municipality"), \DB::raw("max(created) as created_At"))
                                ->groupBy('municipality')
                                ->orderBy('municipality', 'asc')
                                ->pluck('municipality');

        $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $yearNow)
        ->count();

        $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as continent"), \DB::raw("max(created) as created_At"))
                        ->where(DB::raw("YEAR(created)"), "=", $yearNow)
                        ->groupBy('continent')
                        ->orderBy('created_At')
                        ->get();
        

        $touristDataArray = [];

        foreach ($touristData as $data) {
            $touristDataArray['label'][] = $data->continent;
            $touristDataArray['data'][] = (int) $data->count;
        }

        $touristDataArray['chart_data'] = json_encode($touristDataArray);
        
        return view('portal.admin.reports.municipality',['touristData' => $touristDataArray], compact('years', 'countByYear', 'yearNow', 'municipalities'));
    }

    public function filter_municipality(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $municipality = $request->municipality;

        if($month){
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->count();
                                
            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as continent"), \DB::raw("max(created) as created_At"))
                                ->where(DB::raw("YEAR(created)"), "=", $year)
                                ->where(DB::raw("MONTHNAME(created)"), "=", $month)
                                ->where(DB::raw("municipality"), "=", $municipality)
                                ->groupBy('continent')
                                ->orderBy('created_At')
                                ->get();

             $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->continent;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        } else {
            $countByYear = Tourist::where(DB::raw("YEAR(created)"), "=", $year)
                                    ->where(DB::raw("municipality"), "=", $municipality)
                                    ->count();

            $touristData = Tourist::select(\DB::raw("COUNT(*) as count"), \DB::raw("continent as continent"), \DB::raw("max(created) as created_At"))
                            ->where(DB::raw("YEAR(created)"), "=", $year)
                            ->where(DB::raw("municipality"), "=", $municipality)
                            ->groupBy('continent')
                            ->orderBy('created_At')
                            ->get();

            $touristDataArray = [];

            foreach ($touristData as $data) {
                $touristDataArray['label'][] = $data->continent;
                $touristDataArray['data'][] = (int) $data->count;
            }

            // $touristDataArray['chart_data'] = json_encode($touristDataArray);

        }

        return response()->json(['data'=>$touristDataArray, 'countByYear'=>$countByYear, 'month'=>$month, 'year'=>$year]);
        
    }
}
