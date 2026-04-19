<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alat & Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- NOTIF --}}
    @if (session('success'))
        <div id="notif" class="fixed top-6 right-6 bg-green-500 text-white px-5 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 transition-all duration-500">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div id="notif" class="fixed top-6 right-6 bg-red-500 text-white px-5 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 transition-all duration-500">
            {{ session('error') }}
        </div>
    @endif
    @if (session('delete'))
        <div id="notif" class="fixed top-6 right-6 bg-red-600 text-white px-5 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 transition-all duration-500">
            {{ session('delete') }}
        </div>
    @endif

    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden" onclick="closeSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="w-64 bg-slate-900 text-white h-screen fixed left-0 top-0 z-40
        -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col">

        <div class="p-4 border-b border-slate-700 flex items-center gap-3">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <h1 class="text-sm font-bold leading-tight">Peminjaman Alat</h1>
                <p class="text-xs text-slate-300">Sekolah</p>
                <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded bg-slate-700 text-slate-200">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
        </div>

        <ul class="px-4 py-4 text-sm space-y-1 flex-1 overflow-y-auto">

            <li>
                <a href="/admin/dashboard" class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
            </li>

            <li>
                <button onclick="toggleDropdown('userMenu')" class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="userMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/users" class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
                            Data Pengguna
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <button onclick="toggleDropdown('alatMenu')" class="w-full flex justify-between items-center p-2 rounded bg-slate-700 text-white">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <span>Manajemen Alat</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="alatMenu" class="ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/kelola_alat" class="block p-2 rounded bg-slate-600 text-white text-xs">
                            Data Alat & Kategori
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <button onclick="toggleDropdown('transaksiMenu')" class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Monitoring</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="transaksiMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/peminjaman" class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
                            Peminjaman & Pengembalian
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="/admin/log-aktivitas" class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Log Aktivitas
                </a>
            </li>

            <li class="border-t border-slate-700 mt-4 pt-3">
                <form action="/logout" method="POST">
                    @csrf
                    <button class="w-full flex items-center gap-2 text-left p-2 rounded hover:bg-red-600 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </li>

        </ul>
    </aside>

    {{-- Mobile top bar --}}
    <div class="md:hidden flex items-center gap-3 bg-slate-900 text-white px-4 py-3 sticky top-0 z-20">
        <button onclick="toggleSidebar()" class="flex flex-col gap-1.5 p-1">
            <span class="block w-5 h-0.5 bg-white"></span>
            <span class="block w-5 h-0.5 bg-white"></span>
            <span class="block w-5 h-0.5 bg-white"></span>
        </button>
        <span class="text-sm font-medium">Kelola Alat & Kategori</span>
    </div>

    {{-- MAIN CONTENT --}}
    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Alat & Kategori</h1>
        </div>

        {{-- Toolbar Alat --}}
        <div class="flex flex-wrap gap-3 mb-4">
            <input id="searchInput" type="text" placeholder="Cari nama / kategori..."
                class="w-full md:w-72 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"
                onkeyup="filterTable()">
            <button onclick="openModal('modalTambahAlat')"
                class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Alat
            </button>
        </div>

        {{-- Tabel Alat --}}
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th class="p-3 text-left font-medium">Nama</th>
                            <th class="p-3 text-left font-medium">Gambar</th>
                            <th class="p-3 text-left font-medium">Kategori</th>
                            <th class="p-3 text-center font-medium">Hanya Guru</th>
                            <th class="p-3 text-left font-medium">Stok</th>
                            <th class="p-3 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($alats as $alat)
                            <tr class="hover:bg-gray-50 transition-colors table-row"
                                data-nama="{{ strtolower($alat->nama_alat) }}"
                                data-kategori="{{ strtolower($alat->kategori->nama_kategori) }}">
                                <td class="p-3 font-medium text-gray-800">{{ $alat->nama_alat }}</td>
                                <td class="p-3">
                                    @if ($alat->gambar)
                                        <img src="{{ asset('images/' . $alat->gambar) }}" class="w-14 h-14 object-cover rounded-lg">
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="p-3 text-gray-600">{{ $alat->kategori->nama_kategori }}</td>
                                <td class="p-3 text-center">
                                    @if ($alat->hanya_guru)
                                        <span class="inline-block px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Ya</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Tidak</span>
                                    @endif
                                </td>
                                <td class="p-3 text-gray-700">{{ $alat->stok }}</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick='editAlat(@json($alat))'
                                            class="px-3 py-1.5 bg-yellow-500 text-white rounded-lg text-xs hover:bg-yellow-600 transition-colors">
                                            Edit
                                        </button>
                                        <form action="/admin/alat/{{ $alat->id }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Apakah kamu yakin ingin menghapus alat ini?\nTindakan ini tidak dapat di batalkan.')"
                                                class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    Tidak ada alat
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-2">{{ $alats->links() }}</div>

        {{-- Section Kategori --}}
        <div class="flex items-center justify-between mb-4 mt-8">
            <h2 class="text-xl font-bold text-gray-800">Kelola Kategori</h2>
            <button onclick="openTambahKategori()"
                class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kategori
            </button>
        </div>

        {{-- Tabel Kategori --}}
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th class="p-3 text-left font-medium">Nama Kategori</th>
                            <th class="p-3 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($kategoris as $kategori)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-3 text-gray-800">{{ $kategori->nama_kategori }}</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditKategori({{ $kategori->id }}, '{{ $kategori->nama_kategori }}')"
                                            class="px-3 py-1.5 bg-yellow-500 text-white rounded-lg text-xs hover:bg-yellow-600 transition-colors">
                                            Edit
                                        </button>
                                        <form action="/admin/kategori/{{ $kategori->id }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Hapus kategori?')"
                                                class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="p-8 text-center text-gray-400">Belum ada kategori</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $kategoris->links() }}</div>

    </main>

    {{-- MODAL TAMBAH ALAT --}}
    <div id="modalTambahAlat" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <form action="/admin/alat" method="POST" enctype="multipart/form-data"
            class="bg-white w-full max-w-md rounded-xl shadow-xl p-6 space-y-4">
            @csrf
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Tambah Alat</h2>
                <button type="button" onclick="closeModal('modalTambahAlat')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Nama Alat</label>
                <input name="nama" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Kategori</label>
                <select name="kategori_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Gambar</label>
                <input type="file" name="gambar" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3" placeholder="Masukkan deskripsi alat"></textarea>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Stok</label>
                <input type="number" name="stok" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                <input type="checkbox" name="hanya_guru" value="1" class="rounded">
                <span>Hanya untuk Guru</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalTambahAlat')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">Batal</button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">Simpan</button>
            </div>
        </form>
    </div>

    <div id="modalEditAlat" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <form id="formEditAlat" method="POST" enctype="multipart/form-data"
            class="bg-white w-full max-w-md rounded-xl shadow-xl p-6 space-y-4">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Edit Alat</h2>
                <button type="button" onclick="closeModal('modalEditAlat')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Nama Alat</label>
                <input id="editNamaAlat" name="nama" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Kategori</label>
                <select id="editKategoriAlat" name="kategori_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Ganti Gambar <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="file" name="gambar" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Stok</label>
                <input id="editStok" type="number" name="stok" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                <input type="checkbox" id="editHanyaGuru" name="hanya_guru" value="1" class="rounded">
                <span>Hanya untuk Guru</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalEditAlat')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">Batal</button>
                <button class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600 transition-colors">Update</button>
            </div>
        </form>
    </div>

    <div id="tambahKategori" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-sm rounded-xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Tambah Kategori</h2>
                <button type="button" onclick="closeModal('tambahKategori')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="/admin/kategori" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Nama Kategori</label>
                    <input name="nama_kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('tambahKategori')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">Batal</button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditKategori" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-sm rounded-xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-800">Edit Kategori</h2>
                <button type="button" onclick="closeModal('modalEditKategori')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Nama Kategori</label>
                    <input id="editNamaKategori" name="nama_kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modalEditKategori')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">Batal</button>
                    <button class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600 transition-colors">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ─── Notif auto hide ──────────────────────────────────────────────
        const notif = document.getElementById('notif');
        if (notif) {
            setTimeout(() => {
                notif.style.opacity = '0';
                notif.style.transform = 'translateX(100%)';
                setTimeout(() => notif.remove(), 500);
            }, 3000);
        }

        // ─── Sidebar ──────────────────────────────────────────────────────
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('overlay').classList.add('hidden');
        }

        // ─── Dropdown ─────────────────────────────────────────────────────
        function toggleDropdown(id) {
            const menus = ['userMenu', 'alatMenu', 'transaksiMenu'];
            menus.forEach(menuId => {
                const menu = document.getElementById(menuId);
                if (menuId === id) {
                    menu.classList.toggle('hidden');
                } else {
                    menu.classList.add('hidden');
                }
            });
        }

        // ─── Modal ────────────────────────────────────────────────────────
        function openModal(id) {
            const el = document.getElementById(id);
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        // ─── Filter tabel ─────────────────────────────────────────────────
        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.table-row').forEach(row => {
                const nama = row.getAttribute('data-nama') || '';
                const kategori = row.getAttribute('data-kategori') || '';
                row.style.display = (nama.includes(search) || kategori.includes(search)) ? '' : 'none';
            });
        }

        // ─── Edit alat ────────────────────────────────────────────────────
        function editAlat(alat) {
            openModal('modalEditAlat');
            document.getElementById('formEditAlat').action = `/admin/alat/${alat.id}`;
            document.getElementById('editNamaAlat').value = alat.nama_alat;
            document.getElementById('editKategoriAlat').value = alat.kategori_id;
            document.getElementById('editStok').value = alat.stok;
            document.getElementById('editHanyaGuru').checked = alat.hanya_guru == 1;
        }

        // ─── Kategori ─────────────────────────────────────────────────────
        function openTambahKategori() { openModal('tambahKategori'); }

        function openEditKategori(id, nama) {
            openModal('modalEditKategori');
            document.getElementById('editForm').action = `/admin/kategori/${id}`;
            document.getElementById('editNamaKategori').value = nama;
        }
    </script>

</body>
</html>
