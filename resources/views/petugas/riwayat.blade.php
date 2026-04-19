<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden" onclick="closeSidebar()"></div>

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
            <a href="/petugas/dashboard"
                class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
        </li>

        <li>
            <a href="/petugas/peminjaman"
                class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Pengajuan Peminjaman
            </a>
        </li>

        <li>
            <a href="/petugas/monitoring"
                class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Monitoring
            </a>
        </li>

        <li>
            <a href="/petugas/riwayat"
                class="flex items-center gap-2 p-2 rounded bg-slate-700 text-white">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Riwayat Peminjaman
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
    <span class="text-sm font-medium">Riwayat Peminjaman</span>
</div>

<main class="md:ml-64 p-4 md:p-6 min-h-screen">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman</h1>

        <div class="relative">
            <button onclick="toggleProfile()"
                class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm hover:bg-slate-700 transition">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </button>
            <div id="profileDropdown"
                class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg p-4 text-sm z-50 border">
                <div class="font-bold text-gray-800 mb-2">{{ auth()->user()->name }}</div>
                @if (auth()->user()->role === 'petugas')
                    <div class="text-gray-500">Role: Petugas</div>
                    <div class="text-gray-500">Email: {{ auth()->user()->email }}</div>
                @elseif(auth()->user()->status === 'siswa')
                    <div class="text-gray-500">Status: Siswa</div>
                    <div class="text-gray-500">NISN: {{ auth()->user()->nisn }}</div>
                    <div class="text-gray-500">Kelas: {{ auth()->user()->kelas }}</div>
                @elseif(auth()->user()->status === 'guru')
                    <div class="text-gray-500">Status: Guru</div>
                    <div class="text-gray-500">NIP: {{ auth()->user()->nip }}</div>
                @endif
                <div class="mt-3 border-t pt-2">
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="text-red-500 hover:text-red-700 text-sm transition">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">

        {{-- Search & Export --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-5">
            <h2 class="font-semibold text-gray-800">Semua Riwayat Peminjaman</h2>
            <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                <input id="searchInput" type="text" placeholder="Cari nama / alat..."
                    class="w-full sm:w-56 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                    onkeyup="filterTable()">
                <a href="{{ url('/petugas/riwayat/export') }}"
                    class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-slate-800 text-white">
                        <th class="px-4 py-3 text-left rounded-tl-lg">Nama</th>
                        <th class="px-4 py-3 text-left">Alat</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-center">Waktu Pinjam</th>
                        <th class="px-4 py-3 text-center">Waktu Kembali</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Catatan</th>
                        <th class="px-4 py-3 text-center rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divide-y divide-gray-100">
                    @foreach ($peminjaman as $p)
                        <tr class="hover:bg-slate-50 transition table-row"
                            data-nama="{{ strtolower($p->user->name) }}"
                            data-alat="{{ strtolower($p->alat->nama_alat) }}">
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $p->user->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $p->alat->nama_alat }}</td>
                            <td class="px-4 py-3 text-center text-slate-700">{{ $p->jumlah }}</td>
                            <td class="px-4 py-3 text-center text-slate-500 text-xs">
                                {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d-m-Y H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center text-slate-500 text-xs">
                                {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d-m-Y H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($p->status == 'dikembalikan')
                                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                                        Dikembalikan
                                    </span>
                                @elseif ($p->status == 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">
                                        Diproses
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-xs">
                                @if ($p->status == 'ditolak')
                                    <span class="text-red-500">{{ $p->catatan_penolakan }}</span>
                                @elseif ($p->status == 'dikembalikan')
                                    <span class="text-green-600">{{ $p->catatan_pengembalian ?? '-' }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center">
                                    <button onclick='lihatDetail(@json($p))'
                                        class="px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                                        Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $peminjaman->links() }}
        </div>
    </div>

</main>

<div id="modalDetail" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl p-6 space-y-4 shadow-xl mx-4">
        <h2 class="text-lg font-bold text-slate-800">Identitas Peminjam</h2>
        <div id="detailContent" class="space-y-2 text-sm text-slate-600"></div>
        <div class="flex justify-end pt-2">
            <button onclick="closeDetail()"
                class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function toggleProfile() {
        document.getElementById('profileDropdown').classList.toggle('hidden');
    }
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('overlay').classList.toggle('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('overlay').classList.add('hidden');
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#profileDropdown') && !e.target.closest('button[onclick="toggleProfile()"]')) {
            document.getElementById('profileDropdown').classList.add('hidden');
        }
    });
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
        const container = document.getElementById('detailContent');
        let html = `<div><strong>Nama:</strong> ${user.name}</div>`;
        if (user.status === 'siswa') {
            html += `<div><strong>Status:</strong> Siswa</div>
                     <div><strong>NISN:</strong> ${user.nisn ?? '-'}</div>
                     <div><strong>Kelas:</strong> ${user.kelas ?? '-'}</div>`;
        } else if (user.status === 'guru') {
            html += `<div><strong>Status:</strong> Guru</div>
                     <div><strong>NIP:</strong> ${user.nip ?? '-'}</div>`;
        }
        container.innerHTML = html;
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
