<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a href="/admin/dashboard"
                    class="flex items-center gap-2 p-2 rounded bg-slate-700 text-white">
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
                    <svg id="userMenuArrow" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <button onclick="toggleDropdown('alatMenu')"
                    class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <span>Manajemen Alat</span>
                    </div>
                    <svg id="alatMenuArrow" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="alatMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/kelola_alat" class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
                            Data Alat & Kategori
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <button onclick="toggleDropdown('transaksiMenu')"
                    class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Monitoring</span>
                    </div>
                    <svg id="transaksiMenuArrow" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <span class="text-sm font-medium">Dashboard Admin</span>
    </div>

    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
                <p class="text-xs text-slate-500 mb-1">Total Peminjam</p>
                <p class="text-2xl font-bold text-slate-800">{{ $totalPeminjam }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
                <p class="text-xs text-slate-500 mb-1">Petugas</p>
                <p class="text-2xl font-bold text-green-600">{{ $totalPetugas }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
                <p class="text-xs text-slate-500 mb-1">Alat</p>
                <p class="text-2xl font-bold text-yellow-500">{{ $totalAlat }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border hover:shadow-md transition">
                <p class="text-xs text-slate-500 mb-1">Kategori</p>
                <p class="text-2xl font-bold text-purple-600">{{ $totalKategori }}</p>
            </div>

        </div>

        {{-- CHARTS ROW - Berdampingan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

            {{-- Chart Donat: Status Peminjaman --}}
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Grafik Status Peminjaman</h2>
                <div class="flex flex-col items-center">
                    <div class="relative w-full max-w-xs" style="height: 220px;">
                        <canvas id="peminjamanChart"></canvas>
                    </div>
                    {{-- Legend --}}
                    <div class="flex flex-wrap justify-center gap-x-4 gap-y-2 mt-4">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-3 h-3 rounded-full bg-yellow-400"></span>
                            <span class="text-xs text-slate-600">Pending</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-3 h-3 rounded-full bg-blue-500"></span>
                            <span class="text-xs text-slate-600">Dipinjam</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-3 h-3 rounded-full bg-green-600"></span>
                            <span class="text-xs text-slate-600">Dikembalikan</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-xs text-slate-600">Ditolak</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Chart Line: Peminjaman per Bulan --}}
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Total Peminjaman per Bulan</h2>
                <div class="relative w-full" style="height: 260px;">
                    <canvas id="peminjamanBulananChart"></canvas>
                </div>
            </div>

        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
            <h2 class="font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h2>
            <div class="space-y-0 text-sm divide-y divide-gray-100">
                @foreach ($logs->take(5) as $log)
                    <div class="flex justify-between items-start py-3">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-xs font-medium text-slate-600 shrink-0 mt-0.5">
                                {{ strtoupper(substr($log->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <span class="font-medium text-slate-800">{{ $log->user->name ?? '-' }}</span>
                                <span class="text-slate-500"> — {{ $log->aksi }}</span>
                            </div>
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap ml-4 mt-0.5">
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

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

        const ctxDonut = document.getElementById('peminjamanChart');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Dipinjam', 'Dikembalikan', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ $pending }},
                        {{ $dipinjam }},
                        {{ $dikembalikan }},
                        {{ $ditolak }}
                    ],
                    backgroundColor: [
                        '#facc15',
                        '#3b82f6',
                        '#16a34a',
                        '#ef4444'
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                                return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });

        const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dataBulanan = {!! json_encode($peminjamanBulanan) !!};

        let dataFinal = Array(12).fill(0);
        dataBulanan.forEach(item => {
            dataFinal[item.bulan - 1] = item.total;
        });

        const ctxLine = document.getElementById('peminjamanBulananChart');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: bulanLabels,
                datasets: [{
                    label: 'Total Peminjaman',
                    data: dataFinal,
                    tension: 0.4,
                    fill: true,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.08)',
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    borderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#94a3b8',
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#94a3b8'
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
