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

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="w-64 bg-slate-900 text-white h-screen fixed left-0 top-0 z-40
        -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col">

        <div class="p-4 border-b border-slate-700 flex items-center gap-3">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <h1 class="text-sm font-bold leading-tight">Peminjaman Alat</h1>
                <p class="text-xs text-slate-300">Sekolah</p>
            </div>
        </div>

        <ul class="px-4 py-4 text-sm space-y-1 flex-1 overflow-y-auto">

            <li>
                <a href="/peminjam/alat" class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    Daftar Alat
                </a>
            </li>

            <li>
                <a href="/peminjam/pengajuan"
                    class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Pengajuan Peminjaman
                </a>
            </li>

            <li>
                <a href="/peminjam/riwayat" class="flex items-center gap-2 p-2 rounded bg-slate-700 text-white">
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

    {{-- MAIN CONTENT --}}
    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman</h1>
            </div>

            {{-- Profile button --}}
            <div class="relative">
                <button onclick="toggleProfile()"
                    class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm hover:bg-slate-700 transition-colors">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </button>

                <div id="profileDropdown"
                    class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 p-4 text-sm z-50">
                    <div class="flex items-center gap-3 mb-3">
                        <div
                            class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ auth()->user()->status }}</div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-3 space-y-1.5 text-xs text-gray-600">
                        @if (auth()->user()->status === 'siswa')
                            <div class="flex justify-between"><span
                                    class="text-gray-400">NISN</span><span>{{ auth()->user()->nisn }}</span></div>
                            <div class="flex justify-between"><span
                                    class="text-gray-400">Kelas</span><span>{{ auth()->user()->kelas }}</span></div>
                        @else
                            <div class="flex justify-between"><span
                                    class="text-gray-400">NIP</span><span>{{ auth()->user()->nip }}</span></div>
                        @endif
                    </div>
                    <div class="mt-3 border-t border-gray-100 pt-3">
                        <form method="POST" action="/logout">
                            @csrf
                            <button class="flex items-center gap-2 text-red-500 text-xs hover:text-red-700">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">

            <div class="mb-4">
                <input id="searchInput" type="text" placeholder="Cari alat / keperluan..."
                    class="w-full md:w-72 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    onkeyup="filterTable()">
            </div>

            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-800 text-white">
                                <th class="px-4 py-3 text-left font-medium">Alat</th>
                                <th class="px-4 py-3 text-center font-medium">Jumlah</th>
                                <th class="px-4 py-3 text-left font-medium">Keperluan</th>
                                <th class="px-4 py-3 text-center font-medium">Status</th>
                                <th class="px-4 py-3 text-left font-medium">Catatan</th>
                                <th class="px-4 py-3 text-center font-medium">Tgl Pinjam</th>
                                <th class="px-4 py-3 text-center font-medium">Tgl Kembali</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($riwayat as $p)
                                <tr class="hover:bg-gray-50 transition-colors table-row"
                                    data-alat="{{ strtolower($p->alat->nama_alat) }}"
                                    data-keperluan="{{ strtolower($p->keperluan) }}">
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->alat->nama_alat }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $p->jumlah }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $p->keperluan }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($p->status == 'dikembalikan')
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Dikembalikan</span>
                                        @elseif ($p->status == 'ditolak')
                                            <span
                                                class="inline-block px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        @if ($p->status == 'ditolak')
                                            <span class="text-red-500">{{ $p->catatan_penolakan }}</span>
                                        @elseif ($p->status == 'dikembalikan')
                                            <span class="text-green-600">{{ $p->catatan_pengembalian ?? '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-500 whitespace-nowrap">
                                        {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d-m-Y H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-500 whitespace-nowrap">
                                        {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d-m-Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-400">
                                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Belum ada riwayat peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $riwayat->links() }}</div>

        </div>
    </main>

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
            const dropdown = document.getElementById('profileDropdown');
            if (!e.target.closest('#profileDropdown') && !e.target.closest('button')) {
                dropdown.classList.add('hidden');
            }
        });

        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.table-row').forEach(row => {
                const alat = row.getAttribute('data-alat');
                const keperluan = row.getAttribute('data-keperluan');
                row.style.display = (alat.includes(search) || keperluan.includes(search)) ? '' : 'none';
            });
        }
    </script>

</body>

</html>
