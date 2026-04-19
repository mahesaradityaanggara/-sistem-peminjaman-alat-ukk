<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', function ($u) use ($request) {
                    $u->where('name', 'like', '%' . $request->search . '%');
                })->orWhereHas('alat', function ($a) use ($request) {
                    $a->where('nama_alat', 'like', '%' . $request->search . '%');
                });
            });
        }

        $peminjaman = $query->get();

        $total    = Peminjaman::count();
        $pending  = Peminjaman::where('status', 'pending')->count();
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $selesai  = Peminjaman::where('status', 'dikembalikan')->count();

        return view('admin.TransaksiPeminjaman', compact(
            'peminjaman',
            'total',
            'pending',
            'dipinjam',
            'selesai'
        ));
    }

    public function destroy($id)
    {
        $data = Peminjaman::findOrFail($id);

        $data->delete();

        return back()->with('success', 'Data transaksi berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new PeminjamanExport, 'peminjaman.xlsx');
    }

}
