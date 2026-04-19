<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            // statistik utama
            'totalUser'     => User::where('role', 'peminjam')->count(),
            'totalPetugas'  => User::where('role', 'petugas')->count(),
            'totalPeminjam' => User::where('role', 'peminjam')->count(),
            'totalAlat'     => Alat::count(),
            'totalKategori' => Kategori::count(),

            // status peminjaman
            'pending'       => Peminjaman::where('status', 'pending')->count(),
            'dipinjam'     => Peminjaman::where('status', 'disetujui')->count(),
            'dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
            'ditolak'      => Peminjaman::where('status', 'ditolak')->count(),

            // grafik bulanan
            'peminjamanBulanan' => Peminjaman::select(
                    DB::raw('MONTH(created_at) as bulan'),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get(),

            // log aktivitas
            'logs' => LogAktivitas::latest()->get(),
        ]);
    }
}
