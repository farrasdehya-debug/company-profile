<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Teacher;

class PageController extends Controller
{
    /**
     * Halaman Beranda (Home)
     */
    public function home()
    {
        $featuredTeachers = Teacher::orderBy('id', 'asc')->take(4)->get();
        $totalTeachers = Teacher::count();

        return view('pages.home', compact('featuredTeachers', 'totalTeachers'));
    }

    /**
     * Halaman Tentang Kami (About Us)
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Halaman Kontak (Contact)
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
