<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function services()
    {
        return view('pages.services');
    }

    public function doctors()
    {
        return view('pages.doctors');
    }

    public function departments()
    {
        return view('pages.departments');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
