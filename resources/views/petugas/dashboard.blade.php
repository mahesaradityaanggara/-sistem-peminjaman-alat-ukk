<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden" onclick="closeSidebar()"></div>

{{-- ===== SIDEBAR (sama persis dengan Admin) ===== --}}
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
                class="flex items-center gap-2 p-2 rounded bg-slate-700 text-white">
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
                class="flex items-center gap-2 p-2 rounded hover:bg-slate-700 text-slate-300">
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
    <span class="text-sm font-medium">Dashboard Petugas</span>
</div>

<main class="md:ml-64 p-4 md:p-6 min-h-screen">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Petugas</h1>

        {{-- Profile button --}}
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
                    <div class="text-gray-500">NISN: {{ auth()->user()->nisn ?? '-' }}</div>
                    <div class="text-gray-500">Kelas: {{ auth()->user()->kelas ?? '-' }}</div>
                @elseif(auth()->user()->status === 'guru')
                    <div class="text-gray-500">Status: Guru</div>
                    <div class="text-gray-500">NIP: {{ auth()->user()->nip ?? '-' }}</div>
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

    {{-- Stats cards (sama style dengan Admin) --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
            <p class="text-xs text-slate-500 mb-1">Total Pengajuan</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPengajuan }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
            <p class="text-xs text-slate-500 mb-1">Pending</p>
            <p class="text-2xl font-bold text-yellow-500">{{ $pending }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
            <p class="text-xs text-slate-500 mb-1">Disetujui</p>
            <p class="text-2xl font-bold text-green-600">{{ $disetujui }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
            <p class="text-xs text-slate-500 mb-1">Ditolak</p>
            <p class="text-2xl font-bold text-red-500">{{ $ditolak }}</p>
        </div>

    </div>

    {{-- Tabel Pengajuan Terbaru --}}
    <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
        <h2 class="font-semibold text-gray-800 mb-4">Pengajuan Terbaru (Perlu Ditindaklanjuti)</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-slate-800 text-white">
                        <th class="px-4 py-3 text-left rounded-tl-lg">Nama Peminjam</th>
                        <th class="px-4 py-3 text-left">Alat</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center rounded-tr-lg">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($pengajuan as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-medium text-slate-800">
                                {{ $p->user->name }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $p->alat->nama_alat }}
                            </td>
                            <td class="px-4 py-3 text-center font-semibold text-slate-700">
                                {{ $p->jumlah }}
                            </td>
                            <td id="status-{{ $p->id }}" class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">
                                    Pending
                                </span>
                            </td>
                            <td id="aksi-{{ $p->id }}" class="px-4 py-3">
                                <div class="flex justify-center items-center gap-2">
                                    <button onclick='lihatDetail(@json($p))'
                                        class="px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                                        Lihat
                                    </button>
                                    <button onclick="setujui({{ $p->id }})"
                                        class="px-3 py-1.5 text-xs bg-green-600 hover:bg-green-700 text-white rounded transition">
                                        Setujui
                                    </button>
                                    <button onclick="tolak({{ $p->id }})"
                                        class="px-3 py-1.5 text-xs bg-red-600 hover:bg-red-700 text-white rounded transition">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">
                                Tidak ada pengajuan peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-right">
            <a href="/petugas/peminjaman" class="text-sm text-slate-600 hover:text-slate-900 hover:underline transition">
                Lihat semua pengajuan →
            </a>
        </div>
    </div>

</main>

{{-- Modal Detail --}}
<div id="modalDetail" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl p-6 space-y-4 shadow-xl mx-4">
        <h2 class="text-lg font-bold text-slate-800">Detail Peminjam</h2>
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
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('overlay').classList.toggle('hidden');
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('overlay').classList.add('hidden');
    }

    function toggleProfile() {
        document.getElementById('profileDropdown').classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('profileDropdown');
        if (!e.target.closest('#profileDropdown') && !e.target.closest('button[onclick="toggleProfile()"]')) {
            dropdown.classList.add('hidden');
        }
    });

    function lihatDetail(data) {
        const user = data.user;
        const container = document.getElementById('detailContent');
        let html = `<div><strong>Nama:</strong> ${user.name}</div>`;
        if (user.status === 'siswa') {
            html += `
                <div><strong>Status:</strong> Siswa</div>
                <div><strong>NISN:</strong> ${user.nisn ?? '-'}</div>
                <div><strong>Kelas:</strong> ${user.kelas ?? '-'}</div>`;
        } else if (user.status === 'guru') {
            html += `
                <div><strong>Status:</strong> Guru</div>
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

    function setujui(id) {
        fetch(`/petugas/peminjaman/${id}/setujui`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (!res.success) { alert(res.message); return; }
            document.getElementById(`status-${id}`).innerHTML = `
                <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Disetujui</span>`;
            document.getElementById(`aksi-${id}`).innerHTML = '<span class="text-slate-400 text-xs">-</span>';
        });
    }

    function tolak(id) {
        if (!confirm('Yakin mau menolak peminjaman ini?')) return;
        fetch(`/petugas/peminjaman/${id}/tolak`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (!res.success) { alert(res.message); return; }
            document.getElementById(`status-${id}`).innerHTML = `
                <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Ditolak</span>`;
            document.getElementById(`aksi-${id}`).innerHTML = '<span class="text-slate-400 text-xs">-</span>';
        });
    }
</script>

</body>
</html>
