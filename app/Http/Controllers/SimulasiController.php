<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simulasi;
use Barryvdh\DomPDF\Facade\Pdf;

class SimulasiController extends Controller
{
    public function index()
    {
        return view('simulasi.index');
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'otr' => 'required|numeric|min:1000000',
            'dp_percent' => 'required|numeric|min:0|max:100',
            'tenor' => 'required|integer|min:1',
        ]);

        $otr = $request->otr;
        $dpPercent = $request->dp_percent;
        $tenor = $request->tenor;

        // Menentukan bunga otomatis berdasarkan tenor
        if ($tenor <= 12) {
            $bungaTahunan = 12;
        } elseif ($tenor <= 24) {
            $bungaTahunan = 14;
        } else {
            $bungaTahunan = 16.5;
        }

        $dpNominal = $otr * ($dpPercent / 100);
        $pokokPinjaman = $otr - $dpNominal;
        $bungaPerBulan = ($bungaTahunan / 12) / 100;
        $angsuranPerBulan = $pokokPinjaman * ($bungaPerBulan * pow(1 + $bungaPerBulan, $tenor)) / (pow(1 + $bungaPerBulan, $tenor) - 1);
        $totalPembayaran = $angsuranPerBulan * $tenor;
        $totalBunga = $totalPembayaran - $pokokPinjaman;

        $sim = Simulasi::create([
            'otr' => $otr,
            'dp_percent' => $dpPercent,
            'dp_nominal' => $dpNominal,
            'pokok_pinjaman' => $pokokPinjaman,
            'tenor' => $tenor,
            'bunga_tahun' => $bungaTahunan,
            'angsuran_per_bulan' => $angsuranPerBulan,
            'total_bunga' => $totalBunga,
            'total_pembayaran' => $totalPembayaran,
        ]);

        return view('simulasi.hasil', compact(
            'sim',
            'otr',
            'dpPercent',
            'dpNominal',
            'pokokPinjaman',
            'tenor',
            'bungaTahunan',
            'angsuranPerBulan',
            'totalBunga',
            'totalPembayaran'
        ));
    }

    public function downloadPdf($id)
    {
        $sim = Simulasi::findOrFail($id);
        $pdf = Pdf::loadView('simulasi.pdf', ['sim' => $sim]);
        return $pdf->download('Simulasi-Cicilan-' . $sim->id . '.pdf');
    }
}
