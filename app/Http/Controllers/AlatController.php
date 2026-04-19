<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;

class AlatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->status === 'guru') {
            $alats = Alat::with('kategori')->get();
        } else {
            $alats = Alat::with('kategori')
                ->where('hanya_guru', false)
                ->get();
        }

        $kategoris = Kategori::all();

        return view('peminjam.alat', compact('alats', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'keperluan' => 'required'
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if (auth()->user()->status === 'siswa' && $alat->hanya_guru) {
            abort(403);
        }

        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'alat_id' => $alat->id,
            'jumlah' => $request->jumlah,
            'keperluan' => $request->keperluan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan berhasil');
    }
}
