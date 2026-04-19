<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin');

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('role')->get();

        return view('admin.data_pengguna', compact('users'));
    }

    public function create()
    {
        return view('admin.tambah_pengguna');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:petugas',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'petugas',
            'status' => null,
            'nisn' => null,
            'kelas' => null,
            'nip' => null,
        ]);

        return back()->with('success', 'Akun petugas berhasil dibuat');
    }

    public function edit(User $user)
    {
        return view('admin.edit_pengguna', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = [
            'name' => $request->name,
        ];

        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        if ($user->role === 'peminjam') {
            $data['status'] = $request->status;

            if ($request->status === 'siswa') {
                $data['nisn'] = $request->nisn;
                $data['kelas'] = $request->kelas;
                $data['nip'] = null;
            } else {
                $data['nip'] = $request->nip;
                $data['nisn'] = null;
                $data['kelas'] = null;
            }
        } else {
            $data['status'] = null;
            $data['nisn'] = null;
            $data['kelas'] = null;
            $data['nip'] = null;
        }

        $user->update($data);

        return back()->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','User berhasil dihapus');
    }
}

