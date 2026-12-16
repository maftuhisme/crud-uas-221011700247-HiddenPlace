<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    // Export laporan data wisata ke PDF
    public function wisata()
    {
        $wisatas = Wisata::orderBy('nama_wisata')->get();

        $pdf = Pdf::loadView(
            'admin.wisata.pdf',
            compact('wisatas')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-wisata-hiddenplace.pdf');
    }
}
