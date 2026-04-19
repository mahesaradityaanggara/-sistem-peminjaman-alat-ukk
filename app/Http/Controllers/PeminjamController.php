<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;

class PeminjamController extends Controller
{
    public function pengajuan()
    {
        $pengajuan = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->where('is_update', 0)
            ->whereIn('status', ['pending', 'disetujui'])
            ->latest()
            ->get();

        return view('peminjam.pengajuan', compact('pengajuan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // bikin request update (is_update = 1)
        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $peminjaman->alat_id,
            'jumlah' => $request->jumlah,
            'keperluan' => $peminjaman->keperluan,
            'status' => 'update_pending',
            'is_update' => 1,
            'parent_id' => $peminjaman->id
        ]);

        return back()->with('success', 'Pengajuan update berhasil dikirim');
    }

    public function riwayat()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['dikembalikan', 'ditolak'])
            ->latest()
            ->paginate(10);

        return view('peminjam.riwayat', compact('riwayat'));
    }

    public function pengembalian($id)
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $peminjaman->alat->increment('stok', $peminjaman->jumlah);

        $peminjaman->update([
            'status' => 'dikembalikan',
            'catatan_pengembalian' => 'Dikembalikan dalam kondisi baik'
        ]);

        return back()->with('success', 'Alat berhasil dikembalikan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'keperluan' => 'required'
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'keperluan' => $request->keperluan,
            'status' => 'pending'
        ]);

        return redirect('/peminjam/pengajuan')
            ->with('success','Pengajuan berhasil dikirim');
    }

}
