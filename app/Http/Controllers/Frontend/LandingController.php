<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    //

        public function index()
        {
            return view('landing.landing_page');
        }

 public function contactPage()
    {
        return view('landing.contact');
    }

 public function aboutPage()
    {
        return view('landing.about');
    }
    
    public function shopPage()
    {
        return view('landing.shop');
    }

}
