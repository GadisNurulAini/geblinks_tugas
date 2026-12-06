<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;

class CompanyProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.index', [
            'item' => CompanyProfile::first() ?? new CompanyProfile(),
        ]);
    }
}