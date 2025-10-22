<?php

namespace App\Http\Controllers\Front;

class PageController
{
    public function about()
    {
        return view('front.home.about');
    }

    public function contact()
    {
        return view('front.home.contact');
    }
}
