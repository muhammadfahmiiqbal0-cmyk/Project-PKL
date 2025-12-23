<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use App\Models\Pegawai;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pegawai
        $totalPegawai = Pegawai::count();

        // Total semua cuti
        $totalCuti = Cuti::count();

        // Total cuti berdasarkan status
        $cutiDisetujui = Cuti::where('status', 'disetujui')->count();
        $cutiDitolak   = Cuti::where('status', 'ditolak')->count();
        $cutiPending   = Cuti::where('status', 'menunggu')->count(); // FIX

        // Statistik cuti berdasarkan unit kerja
        $cutiPerUnitKerja = Cuti::join('pegawai', 'cuti.pegawai_id', '=', 'pegawai.id')
            ->selectRaw('pegawai.unit_kerja, COUNT(cuti.id) as total')
            ->groupBy('pegawai.unit_kerja')
            ->get();

        // Data cuti terbaru
        $cutiTerbaru = Cuti::with(['pegawai'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Data pegawai terbaru (FIX role tidak tampil)
        $pegawaiTerbaru = Pegawai::with('user.roles') // ← hanya ini dibenarkan
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalPegawai',
            'totalCuti',
            'cutiDisetujui',
            'cutiDitolak',
            'cutiPending',
            'cutiPerUnitKerja',
            'cutiTerbaru',
            'pegawaiTerbaru'
        ));
    }
}
