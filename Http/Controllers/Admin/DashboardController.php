<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Bike;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'bikeCount' => Bike::count(),
            'articleCount' => Article::count(),
            'profileCount' => CompanyProfile::count(),
            'galleryCount' => Gallery::count(),
            'availableBikeCount' => Bike::where('available', true)->count(),
        ]);
    }
}
