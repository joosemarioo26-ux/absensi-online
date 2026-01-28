<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Download laporan absensi PDF
     */
    public function absensiPDF()
    {
        // Ambil data absensi + relasi user
        $absensis = Absensi::with('user')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Generate PDF
        $pdf = Pdf::loadView('laporan.absensi', compact('absensis'))
            ->setPaper('a4', 'portrait');

        // Download file
        return $pdf->Stream('laporan-absensi.pdf');
    }
}
