<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden" onclick="closeSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="w-64 bg-slate-900 text-white h-screen fixed left-0 top-0 z-40
        -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col">

        {{-- Brand --}}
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
                    class="w-full flex justify-between items-center p-2 rounded bg-slate-700 text-white">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </div>
                    <svg class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="userMenu" class="ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/users"
                            class="block p-2 rounded bg-slate-600 text-white text-xs">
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
                    <svg class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    class="w-full flex justify-between items-center p-2 rounded hover:bg-slate-700 text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Monitoring</span>
                    </div>
                    <svg class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <ul id="transaksiMenu" class="hidden ml-6 mt-1 space-y-1 border-l border-slate-700 pl-3">
                    <li>
                        <a href="/admin/peminjaman"
                            class="block p-2 rounded hover:bg-slate-700 text-slate-400 hover:text-white text-xs">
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
        <span class="text-sm font-medium">Kelola Data Pengguna</span>
    </div>

    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Data Pengguna</h1>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <form method="GET">
                <select name="role" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Role</option>
                    <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="peminjam" {{ request('role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                </select>
            </form>
            <button onclick="openCreateModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Petugas
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th class="p-3 text-left font-medium">Nama</th>
                            <th class="p-3 text-left font-medium">Role</th>
                            <th class="p-3 text-left font-medium">Status</th>
                            <th class="p-3 text-left font-medium">Identitas</th>
                            <th class="p-3 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-3 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="p-3">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs capitalize
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' :
                                           ($user->role === 'petugas' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="p-3 capitalize text-gray-600">{{ $user->status ?? '-' }}</td>
                                <td class="p-3 text-gray-600">
                                    @if ($user->status === 'siswa')
                                        NISN: {{ $user->nisn }}, KELAS: {{ $user->kelas }}
                                    @elseif ($user->status === 'guru')
                                        NIP: {{ $user->nip }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button onclick="openEditModal({{ $user }})"
                                            class="px-3 py-1.5 bg-yellow-500 text-white rounded-lg text-xs hover:bg-yellow-600 transition-colors">
                                            Edit
                                        </button>
                                        <form action="/admin/users/{{ $user->id }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Apakah kamu yakin ingin menghapus user ini?\nTindakan ini tidak dapat dibatalkan.')"
                                                class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @if ($users->count() === 0)
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Data pengguna tidak ditemukan
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <form method="POST" id="editForm"
            class="bg-white w-full max-w-lg rounded-xl shadow-xl p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Edit Pengguna</h2>
                <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Nama</label>
                <input name="name" id="edit_name"
                    class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Password Baru <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="password" name="password"
                    class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div id="peminjamField" class="hidden space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Status</label>
                    <select name="status" id="edit_status"
                        class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="toggleIdentitas()">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                    </select>
                </div>

                <div id="siswaField" class="hidden space-y-2">
                    <input name="nisn" id="edit_nisn" placeholder="NISN"
                        class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input name="kelas" id="edit_kelas" placeholder="Kelas"
                        class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div id="guruField" class="hidden">
                    <input name="nip" id="edit_nip" placeholder="NIP"
                        class="w-full border border-gray-300 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <div id="createModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <form action="/admin/users" method="POST"
            class="bg-white w-full max-w-lg rounded-xl shadow-xl p-6 space-y-4">
            @csrf

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Tambah Petugas</h2>
                <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Nama</label>
                <input type="text" name="name" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Email</label>
                <input type="email" name="email" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Role</label>
                <select name="role" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Role --</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCreateModal()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <script>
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

        // ─── Modal Edit ───────────────────────────────────────────────────
        function openEditModal(user) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
            document.getElementById('editForm').action = `/admin/users/${user.id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('peminjamField').classList.add('hidden');

            if (user.role === 'peminjam') {
                document.getElementById('peminjamField').classList.remove('hidden');
                document.getElementById('edit_status').value = user.status;
                toggleIdentitas();
                document.getElementById('edit_nisn').value = user.nisn ?? '';
                document.getElementById('edit_kelas').value = user.kelas ?? '';
                document.getElementById('edit_nip').value = user.nip ?? '';
            }
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        function toggleIdentitas() {
            const status = document.getElementById('edit_status').value;
            document.getElementById('siswaField').classList.add('hidden');
            document.getElementById('guruField').classList.add('hidden');
            if (status === 'siswa') {
                document.getElementById('siswaField').classList.remove('hidden');
            } else {
                document.getElementById('guruField').classList.remove('hidden');
            }
        }

        // ─── Modal Create ─────────────────────────────────────────────────
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
            document.getElementById('createModal').classList.add('flex');
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
            document.getElementById('createModal').classList.remove('flex');
        }
    </script>

</body>
</html>
