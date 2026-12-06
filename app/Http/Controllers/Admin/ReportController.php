<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $pdf = Pdf::loadView('admin.reports.products', [
            'items' => Product::orderBy('id')->get(),
            'date'  => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-produk-geblinks.pdf');
    }
}