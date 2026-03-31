<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

abstract class Controller
{
     public function index()
    {
        return view('landing');
    }

     public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function library()
    {
        return view('library');
    }

    public function dashboardadmin()
    {
        return view('dashboardadmin');
    }
}
