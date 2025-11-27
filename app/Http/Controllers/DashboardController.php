<?php

namespace App\Http\Controllers;

use App\Models\Detail;
use App\Models\Member;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendapatan = (float) Penjualan::sum("total");
        $totalBarang = (int) Detail::sum("jumlah");
        $totalMember = (int) Member::count() - 1;
        $totalKasir = (int) User::count();

        $penjualanTerbaru = Penjualan::latest('created_at')->take(5)->get();
        $memberTerbaru = Member::latest('created_at')->orWhere('status', 'aktif')->take(5)->get();

        return view('home.dashboard', compact('totalPendapatan','totalBarang','totalMember','totalKasir', 'penjualanTerbaru', 'memberTerbaru'));
    }
}
