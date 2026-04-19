<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Alat;
use App\Models\Kategori;

class KelolaAlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::with('kategori')->latest();

        // 🔍 SEARCH
        if ($request->search) {
            $query->where('nama_alat', 'like', '%' . $request->search . '%');
        }

        // PAGINATION
        $alats = $query->paginate(5, ['*'], 'alat_page')->withQueryString();
        $kategoris = Kategori::paginate(5, ['*'], 'kategori_page')->withQueryString();

        return view('admin.kelola_alat', compact('alats', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $gambar);
        }

        Alat::create([
            'nama_alat'   => $request->nama,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok,
            'hanya_guru'  => $request->has('hanya_guru'),
            'gambar'      => $gambar,
            'deskripsi'   => $request->deskripsi

        ]);

        return redirect()->back()->with('success', 'Alat berhasil ditambahkan');

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'nama_alat'   => $request->nama,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok,
            'hanya_guru'  => $request->has('hanya_guru'),
        ];

        // kalau upload gambar baru
        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            if ($alat->gambar && File::exists(public_path('images/' . $alat->gambar))) {
                File::delete(public_path('images/' . $alat->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);

            $data['gambar'] = $namaFile;
        }

        $alat->update($data);

        return redirect()->back()->with('success', 'Alat berhasil di perbarui');

        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->gambar && File::exists(public_path('images/' . $alat->gambar))) {
            File::delete(public_path('images/' . $alat->gambar));
        }

        $alat->delete();

        return redirect()->back()->with('delete', 'Alat berhasil dihapus');

        Kategori::destroy($id);

        return back()->with('delete', 'Kategori berhasil dihapus');
    }

}
