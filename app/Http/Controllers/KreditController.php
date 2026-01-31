<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class KreditController extends Controller
{
    public function index() {
        return view('simulasi');
    }

    private function kalkulasiKredit($request) {
        $otr = (float) $request->harga_otr ?: 0;
        $dp_persen = (float) $request->dp ?: 0;
        $tenor = (int) $request->tenor ?: 1; 
        $tgl_mulai = Carbon::parse($request->tgl_mulai ?: now());

        $bunga_persen = ($tenor <= 12) ? 12 : (($tenor <= 24) ? 14 : 16.5);
        $dp_nominal = $otr * ($dp_persen / 100);
        $pokok_utang = $otr - $dp_nominal;
        $total_bunga = $pokok_utang * ($bunga_persen / 100);
        $angsuran_per_bulan = ($pokok_utang + $total_bunga) / $tenor;

        return compact('otr', 'dp_nominal', 'pokok_utang', 'bunga_persen', 'total_bunga', 'angsuran_per_bulan', 'tenor', 'tgl_mulai');
    }

    public function hitung(Request $request) {
        if (!$request->has('harga_otr')) return redirect('/');

        $res = $this->kalkulasiKredit($request);
        $jadwalArr = []; 

        for ($i = 1; $i <= $res['tenor']; $i++) {
            $jadwalArr[] = [
                'kontrak_no' => $request->kontrak_no ?: 'AGR00001',
                'angsuran_ke' => $i,
                'nominal' => $res['angsuran_per_bulan'],
                'tanggal' => $res['tgl_mulai']->copy()->addMonths($i - 1)->format('d/m/Y'),
            ];
        }

        $jadwal = collect($jadwalArr)->paginate(10);
        return view('simulasi', array_merge($res, ['hasil' => true, 'data' => (object) $request->all(), 'jadwal' => $jadwal]));
    }

    public function exportPdf(Request $request) {
        if (!$request->has('tenor')) return redirect('/');
        $res = $this->kalkulasiKredit($request);
        $jadwalFull = [];

        for ($i = 1; $i <= $res['tenor']; $i++) {
            $jadwalFull[] = [
                'kontrak_no' => $request->kontrak_no ?: 'AGR00001',
                'angsuran_ke' => $i,
                'nominal' => $res['angsuran_per_bulan'],
                'tanggal' => $res['tgl_mulai']->copy()->addMonths($i - 1)->format('d/m/Y'),
            ];
        }

        $pdf = Pdf::loadView('pdf_jadwal', array_merge($res, ['jadwal' => $jadwalFull, 'kontrak_no' => $request->kontrak_no ?: 'AGR00001', 'client_name' => $request->client_name ?: 'Sugus']));
        return $pdf->download('jadwal_angsuran.pdf');
    }
}