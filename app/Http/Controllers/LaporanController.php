<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // Gunakan DomPDF untuk cetak PDF

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan antrian dengan filter waktu.
     */
    public function index(Request $request)
    {
        
        
        $query = Antrian::whereNotNull('tujuan')->with(['relasi_tujuan']);

        // Ambil tanggal dari request (jika ada)
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query data berdasarkan filter waktu
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }else{
            $query->whereDate('created_at', now()->toDateString());
        }

        
        if (Auth::user()->role == 'headadmin') {
            # code...
            $cabang = Cabang::all();
            $cabang_id = Cabang::find($request->cabang_id);
            if ($request->cabang_id) {
                $query->where('cabang_id', $request->cabang_id);
                $laporan = $query->get();
            }else{
                $laporan =[];
            }
            
            return view('laporan', compact('laporan', 'startDate', 'endDate','cabang','cabang_id'));
        }else{
            $laporan = $query->get();
            $cabang_id = Cabang::find(Auth::user()->cabang_id);
            return view('laporan', compact('laporan', 'startDate', 'endDate','cabang_id'));
            
        }
    }

    /**
     * Cetak laporan antrian berdasarkan filter waktu.
     */
    public function cetak(Request $request)
    {
        // Ambil tanggal dari request
        $startDate = $request->input('start_date')??now()->toDateString();
        $endDate = $request->input('end_date')??now()->toDateString();
        // dd($startDate,$endDate);
        // Validasi agar start_date <= end_date
        if ($startDate && $endDate && $startDate > $endDate) {
            return back()->with('error', 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
        }

        // Query hanya data dalam rentang waktu yang dipilih
        $query = Antrian::query();
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $laporan = $query->get();

        // Jika tidak ada data dalam rentang waktu, tampilkan pesan error
        if ($laporan->isEmpty()) {
            return back()->with('error', 'Tidak ada data dalam rentang waktu yang dipilih.');
        }

        // Jika user ingin mengunduh sebagai PDF
        if ($request->has('download')) {
            $pdf = Pdf::loadView('cetakLaporan', compact('laporan', 'startDate', 'endDate'))
                      ->setPaper('A4', 'portrait');

            return $pdf->stream('laporan_antrian_' . now()->format('YmdHis') . '.pdf');
        }

        // Jika hanya menampilkan halaman cetak
        return view('cetakLaporan', compact('laporan', 'startDate', 'endDate'));
    }
}
