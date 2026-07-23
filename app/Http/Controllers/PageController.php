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

    public function pricing()
    {
        return view('pages.pricing');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function profile()
    {
        return view('pages.profile');
    }

    public function changelog()
    {
        return view('pages.changelog');
    }

    public function gallery()
    {
        return view('pages.gallery');
    }
}
