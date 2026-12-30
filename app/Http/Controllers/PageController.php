<?php

namespace App\Http\Controllers;

use App\Models\Formation;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function courses()
    {
        $formations = Formation::with('formateur')
            ->latest()
            ->get();

        return view('pages.courses', compact('formations'));
    }

    public function team()
    {
        return view('pages.team');
    }

    public function testimonial()
    {
        return view('pages.testimonial');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function categories()
    {
        return view('pages.categories');
    }
}