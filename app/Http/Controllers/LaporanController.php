<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::with('details')->get();

        $dataLaporan = $penjualan->map(function($p) {
            $total_penjualan = (float) $p->total;
            $total_barang = $p->details->sum('jumlah');

            return [
                'tanggal' => $p->tgl,
                'no_bon' => $p->no_bon,
                'total_barang' => $total_barang,
                'total_penjualan' => $total_penjualan,
                'pembayaran' => $p->bayar,
                'pendapatan' => $total_penjualan
            ];
            
        });


        $totalPendapatanSemua = $dataLaporan->sum('total_penjualan');

        return view('home.laporan', compact('dataLaporan','totalPendapatanSemua'));
    }

}
