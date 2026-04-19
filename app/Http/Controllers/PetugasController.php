<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Exports\RiwayatExport;
use Maatwebsite\Excel\Facades\Excel;

class PetugasController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user','alat'])
            ->whereIn('status',['pending','update_pending'])
            ->get();

        return view('petugas.peminjaman', compact('peminjaman'));
    }

    public function dashboard()
    {
        $totalPengajuan = Peminjaman::where('is_update', 0)->count();
        $pending = Peminjaman::where('status', 'pending')->where('is_update', 0)->count();
        $disetujui = Peminjaman::where('status', 'disetujui')->where('is_update', 0)->count();
        $ditolak = Peminjaman::where('status', 'ditolak')->where('is_update', 0)->count();

        $pengajuan = Peminjaman::with(['user', 'alat'])
            ->where('status', 'pending')
            ->where('is_update', 0)
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalPengajuan',
            'pending',
            'disetujui',
            'ditolak',
            'pengajuan'
        ));
    }

   public function monitoring()
    {
        $peminjaman = Peminjaman::with(['user','alat'])
            ->where('status', 'disetujui')
            ->where('is_update', 0)
            ->orderBy('created_at','desc')
            ->get();

        return view('petugas.monitoring', compact('peminjaman'));
    }

    public function riwayat()
    {
        $peminjaman = Peminjaman::with(['user','alat'])
            ->where('is_update', 0)
            ->whereIn('status', ['dikembalikan', 'ditolak'])
            ->latest()
            ->paginate(10);

        return view('petugas.riwayat', compact('peminjaman'));
    }

    public function exportRiwayat()
    {
        return Excel::download(new RiwayatExport, 'riwayat_pengembalian.xlsx');
    }

    public function kembalikan(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['alat','user'])->findOrFail($id);

        if ($peminjaman->status !== 'disetujui') {
            return back();
        }

        $peminjaman->alat->increment('stok', $peminjaman->jumlah);

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
            'catatan_pengembalian' => $request->catatan ?? 'Dikembalikan'
        ]);

        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aksi' => 'Pengembalian',
            'deskripsi' =>
                'Petugas '.auth()->user()->name.
                ' memproses pengembalian dari '.$peminjaman->user->name.
                ' untuk alat '.$peminjaman->alat->nama_alat.
                ' sebanyak '.$peminjaman->jumlah.' unit'
        ]);

        return back()->with('success','Alat berhasil dikembalikan');
    }

    public function setujui($id)
    {
        $peminjaman = Peminjaman::with(['alat','user'])->findOrFail($id);

        if ($peminjaman->alat->stok < $peminjaman->jumlah) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi'
            ], 422);
        }

        if ($peminjaman->is_update) {

            $parent = Peminjaman::find($peminjaman->parent_id);

            // simpan jumlah lama buat log
            $jumlahLama = $parent->jumlah;

            // balikin stok lama
            $peminjaman->alat->increment('stok', $jumlahLama);

            // kurangi stok baru
            $peminjaman->alat->decrement('stok', $peminjaman->jumlah);

            // update jumlah
            $parent->jumlah = $peminjaman->jumlah;
            $parent->save();

            // 🔥 LOG UPDATE
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'Setujui Update Peminjaman',
                'deskripsi' =>
                    'Petugas '.auth()->user()->name.
                    ' menyetujui UPDATE peminjaman oleh '.$peminjaman->user->name.
                    ' untuk alat '.$peminjaman->alat->nama_alat.
                    ' dari '.$jumlahLama.' menjadi '.$peminjaman->jumlah.' unit'
            ]);

        } else {

            $peminjaman->alat->decrement('stok', $peminjaman->jumlah);

            // 🔥 LOG NORMAL
            LogAktivitas::create([
                'user_id' => auth()->id(),
                'aksi' => 'Setujui Peminjaman',
                'deskripsi' =>
                    'Petugas '.auth()->user()->name.
                    ' menyetujui peminjaman oleh '.$peminjaman->user->name.
                    ' untuk alat '.$peminjaman->alat->nama_alat.
                    ' sebanyak '.$peminjaman->jumlah.' unit'
            ]);
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'tanggal_pinjam' => now()
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function tolak(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['alat','user'])->findOrFail($id);

        if ($peminjaman->is_update) {

            $parent = Peminjaman::find($peminjaman->parent_id);

            $parent->update([
                'status' => 'ditolak',
                'catatan_penolakan' => $request->alasan
            ]);

        } else {

            $peminjaman->update([
                'status' => 'ditolak',
                'catatan_penolakan' => $request->alasan
            ]);
        }

        // LOG
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aksi' => 'Tolak Peminjaman',
            'deskripsi' =>
            'Petugas '.auth()->user()->name.
            ' menolak peminjaman oleh '.$peminjaman->user->name.
            ' dengan alasan: '.$request->alasan
        ]);

        return response()->json([
            'success' => true
        ]);
    }
}
