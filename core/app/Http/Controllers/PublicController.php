<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.pages.home');
    }

    public function about()
    {
        return view('public.pages.tentang');
    }

    public function department()
    {
        return view('public.pages.department');
    }

    public function news()
    {
        return view('public.pages.berita');
    }

    public function gallery()
    {
        return view('public.pages.gallery');
    }

    public function contact()
    {
        return view('public.pages.contact');
    }
}
