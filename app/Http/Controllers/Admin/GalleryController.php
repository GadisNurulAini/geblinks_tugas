<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $folder = public_path('images/gallery');
        File::ensureDirectoryExists($folder);

        $photos = collect(File::files($folder))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->map(fn ($f) => [
                'url'  => asset('images/gallery/' . rawurlencode($f->getFilename())),
                'name' => ucwords(str_replace(['-', '_'], ' ', $f->getFilenameWithoutExtension())),
            ])
            ->values();

        return view('admin.galleries.index', ['photos' => $photos]);
    }
}