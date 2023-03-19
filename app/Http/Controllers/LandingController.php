<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        return view('events');
    }

    public function spots()
    {
        return view('spots');
    }

    public function establishments()
    {
        return view('establishments');
    }
}
