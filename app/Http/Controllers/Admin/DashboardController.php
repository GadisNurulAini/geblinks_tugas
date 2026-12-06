<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    public function index()
    {
        $folder = public_path('images/gallery');
        File::ensureDirectoryExists($folder);

        $totalGallery = collect(File::files($folder))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->count();

        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalGallery'  => $totalGallery,
        ]);
    }
}