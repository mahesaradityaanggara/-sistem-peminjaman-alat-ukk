<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Peminjaman & Pengembalian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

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
                <a href="/admin/dashboard"
                    class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
            </li>

            <li>
                <button onclick="toggleDropdown('userMenu')"
                    class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="userMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/users"
                            class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
                            Data Pengguna
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <button onclick="toggleDropdown('alatMenu')"
                    class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <span>Manajemen Alat</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="alatMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/kelola_alat"
                            class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
                            Data Alat & Kategori
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <button onclick="toggleDropdown('transaksiMenu')"
                    class="w-full flex justify-between items-center p-2 rounded bg-slate-700 text-white">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Monitoring</span>
                    </div>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="transaksiMenu" class="ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/peminjaman" class="block p-2 rounded bg-slate-600 text-white text-xs">
                            Peminjaman & Pengembalian
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="/admin/log-aktivitas"
                    class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Log Aktivitas
                </a>
            </li>

            <li class="border-t border-slate-700 mt-4 pt-3">
                <form action="/logout" method="POST">
                    @csrf
                    <button
                        class="w-full flex items-center gap-2 text-left p-2 rounded hover:bg-red-600 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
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
        <span class="text-sm font-medium">Monitoring Peminjaman</span>
    </div>

    {{-- MAIN CONTENT --}}
    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Monitoring Peminjaman & Pengembalian</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">

            <div class="flex flex-wrap gap-3 mb-5">
                <input id="searchInput" type="text" placeholder="Cari nama / alat..."
                    class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    onkeyup="filterTable()">
                <a href="/admin/peminjaman/export"
                    class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-800 text-white">
                                <th class="px-4 py-3 text-left font-medium">Nama</th>
                                <th class="px-4 py-3 text-left font-medium">Alat</th>
                                <th class="px-4 py-3 text-center font-medium">Jumlah</th>
                                <th class="px-4 py-3 text-center font-medium">Waktu Pinjam</th>
                                <th class="px-4 py-3 text-center font-medium">Waktu Kembali</th>
                                <th class="px-4 py-3 text-center font-medium">Status</th>
                                <th class="px-4 py-3 text-center font-medium">Catatan</th>
                                <th class="px-4 py-3 text-center font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($peminjaman as $p)
                                <tr class="hover:bg-gray-50 transition-colors table-row"
                                    data-nama="{{ strtolower($p->user->name) }}"
                                    data-alat="{{ strtolower($p->alat->nama_alat) }}">
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->user->name }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $p->alat->nama_alat }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $p->jumlah }}</td>
                                    <td class="px-4 py-3 text-center text-gray-600 whitespace-nowrap">
                                        {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-600 whitespace-nowrap">
                                        {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($p->status == 'pending')
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-yellow-100 text-yellow-700">Pending</span>
                                        @elseif ($p->status == 'disetujui')
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">Dipinjam</span>
                                        @elseif ($p->status == 'ditolak')
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Ditolak</span>
                                        @else
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($p->status == 'ditolak')
                                            <span class="text-red-500 text-xs">{{ $p->catatan_penolakan }}</span>
                                        @elseif ($p->status == 'dikembalikan')
                                            <span
                                                class="text-green-600 text-xs">{{ $p->catatan_pengembalian ?? '-' }}</span>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <button onclick='lihatDetail(@json($p))'
                                                class="px-3 py-1.5 text-xs bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                                Lihat
                                            </button>
                                            <form action="/admin/peminjaman/{{ $p->id }}" method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus data peminjaman ini?\nTindakan ini tidak dapat dibatalkan.')">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <div id="modalDetail" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-xl shadow-xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Identitas Peminjam</h2>
                <button onclick="closeDetail()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="detailContent" class="space-y-2 text-sm text-slate-700 divide-y divide-gray-100"></div>
            <div class="flex justify-end pt-2">
                <button onclick="closeDetail()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('overlay').classList.add('hidden');
        }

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

        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.table-row').forEach(row => {
                const nama = row.getAttribute('data-nama');
                const alat = row.getAttribute('data-alat');
                row.style.display = (nama.includes(search) || alat.includes(search)) ? '' : 'none';
            });
        }

        function lihatDetail(data) {
            const user = data.user;
            let html = `
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">Nama</span>
                    <span class="font-medium text-gray-800">${user.name}</span>
                </div>`;

            if (user.status === 'siswa') {
                html += `
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="font-medium text-gray-800">Siswa</span>
                </div>
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">NISN</span>
                    <span class="font-medium text-gray-800">${user.nisn ?? '-'}</span>
                </div>
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">Kelas</span>
                    <span class="font-medium text-gray-800">${user.kelas ?? '-'}</span>
                </div>`;
            } else if (user.status === 'guru') {
                html += `
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="font-medium text-gray-800">Guru</span>
                </div>
                <div class="py-2 flex justify-between">
                    <span class="text-gray-500">NIP</span>
                    <span class="font-medium text-gray-800">${user.nip ?? '-'}</span>
                </div>`;
            }

            document.getElementById('detailContent').innerHTML = html;
            document.getElementById('modalDetail').classList.remove('hidden');
            document.getElementById('modalDetail').classList.add('flex');
        }

        function closeDetail() {
            document.getElementById('modalDetail').classList.add('hidden');
            document.getElementById('modalDetail').classList.remove('flex');
        }
    </script>

</body>
</html>
