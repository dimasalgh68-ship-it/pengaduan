<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
/**
 * Halaman dashboard admin yang menampilkan total laporan, laporan yang diproses, laporan yang selesai, dan 5 laporan terbaru.
 *
 * @return \Illuminate\Http\Response
 */
    public function dashboard()
    {
        $totalLaporan = Laporan::count();

        $laporanDiproses = Laporan::where('status', 'diproses')->count();
        $laporanSelesai = Laporan::where('status', 'selesai')->count();

        $recentLaporans = Laporan::with('pelapor')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalLaporan', 
            'laporanDiproses', 
            'laporanSelesai', 
            'recentLaporans'
        ));
    }            
}
