<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'articlesCount' => Article::count(),
            'servicesCount' => Service::count(),
            'galleriesCount' => Gallery::count(),
            'teachersCount' => Teacher::count(),
            'companyProfile' => CompanyProfile::first(),
        ]);
    }
}
