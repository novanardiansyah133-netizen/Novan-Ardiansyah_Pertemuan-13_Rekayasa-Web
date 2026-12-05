<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function bikes()
    {
        $bikes = Bike::orderBy('brand')->get();
        $pdf = Pdf::loadView('reports.bikes', compact('bikes'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-data-sepeda.pdf');
    }
}
