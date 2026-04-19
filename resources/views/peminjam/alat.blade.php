<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat</title>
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
                    {{ ucfirst(auth()->user()->status) }}
                </span>
            </div>
        </div>

        <ul class="px-4 py-4 text-sm space-y-1 flex-1 overflow-y-auto">

            <li>
                <a href="/peminjam/alat"
                    class="flex items-center gap-2 p-2 rounded {{ request()->is('peminjam/alat') ? 'bg-slate-700 text-white' : 'hover:bg-slate-700 text-slate-300' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    Daftar Alat
                </a>
            </li>

            <li>
                <a href="/peminjam/pengajuan"
                    class="flex items-center gap-2 p-2 rounded {{ request()->is('peminjam/peminjaman') ? 'bg-slate-700 text-white' : 'hover:bg-slate-700 text-slate-300' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Pengajuan Peminjaman
                </a>
            </li>

            <li>
                <a href="/peminjam/riwayat"
                    class="flex items-center gap-2 p-2 rounded {{ request()->is('peminjam/riwayat') ? 'bg-slate-700 text-white' : 'hover:bg-slate-700 text-slate-300' }}">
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
        <span class="text-sm font-medium">Daftar Alat</span>
    </div>

    <main class="md:ml-64 p-4 md:p-6 min-h-screen">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Alat Tersedia</h1>

            {{-- Profile --}}
            <div class="relative">
                <button onclick="toggleProfile()"
                    class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-sm hover:bg-slate-700 transition">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </button>
                <div id="profileDropdown"
                    class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg p-4 text-sm z-50 border">
                    <div class="font-bold text-gray-800 mb-2">{{ auth()->user()->name }}</div>
                    <div class="text-gray-500 mb-1">Status: {{ auth()->user()->status }}</div>
                    @if (auth()->user()->status === 'siswa')
                        <div class="text-gray-500">NISN: {{ auth()->user()->nisn }}</div>
                        <div class="text-gray-500">Kelas: {{ auth()->user()->kelas }}</div>
                    @else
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

        {{-- Search & Filter --}}
        <div class="bg-white rounded-xl shadow-sm border p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-3">
                <input id="searchInput" type="text" placeholder="Cari alat... (contoh: laptop)"
                    class="w-full md:w-1/2 px-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                    onkeyup="filterAlat()">
                <select id="kategoriFilter"
                    class="w-full md:w-1/4 px-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                    onchange="filterAlat()">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ strtolower($kategori->nama_kategori) }}">
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Grid Alat --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach ($alats as $alat)
                <div class="bg-white rounded-xl shadow-sm border hover:shadow-md hover:-translate-y-1 transition-all duration-300 alat-card overflow-hidden"
                    data-nama="{{ strtolower($alat->nama_alat) }}"
                    data-kategori="{{ strtolower($alat->kategori->nama_kategori) }}">

                    {{-- Gambar --}}
                    @if ($alat->gambar)
                        <img src="{{ asset('images/' . $alat->gambar) }}" class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif

                    <div class="p-4">
                        <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-medium">
                            {{ $alat->kategori->nama_kategori }}
                        </span>

                        <h3 class="text-base font-semibold text-slate-800 mt-2">
                            {{ $alat->nama_alat }}
                        </h3>

                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            {{ $alat->deskripsi }}
                        </p>

                        <p class="mt-2 text-sm font-bold {{ $alat->stok > 0 ? 'text-green-600' : 'text-red-500' }}">
                            Stok: {{ $alat->stok }}
                        </p>

                        @if ($alat->stok > 0)
                            <button
                                onclick="openModal('{{ $alat->id }}', '{{ $alat->nama_alat }}', {{ $alat->stok }})"
                                class="mt-3 w-full bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-lg text-sm transition active:scale-95">
                                Ajukan Peminjaman
                            </button>
                        @else
                            <button disabled
                                class="mt-3 w-full bg-gray-200 text-gray-400 py-2 rounded-lg text-sm cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </main>

    {{-- Modal Peminjaman --}}
    <div id="modalPeminjaman" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <form method="POST" action="/peminjam/alat"
            class="bg-white w-full max-w-lg rounded-xl shadow-xl p-6 mx-4 space-y-3">
            @csrf
            <input type="hidden" name="alat_id" id="alat_id">

            <h2 class="text-lg font-bold text-slate-800 mb-1">Form Pengajuan Peminjaman</h2>

            <div>
                <label class="text-xs font-medium text-slate-600 mb-1 block">Nama Alat</label>
                <input id="namaAlat" readonly
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-sm text-slate-700">
            </div>

            <div>
                <label class="text-xs font-medium text-slate-600 mb-1 block">Nama Peminjam</label>
                <input readonly value="{{ auth()->user()->name }}"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-sm text-slate-700">
            </div>

            @if (auth()->user()->status === 'siswa')
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">NISN</label>
                    <input readonly value="{{ auth()->user()->nisn }}"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-sm text-slate-700">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Kelas</label>
                    <input readonly value="{{ auth()->user()->kelas }}"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-sm text-slate-700">
                </div>
            @else
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">NIP</label>
                    <input readonly value="{{ auth()->user()->nip }}"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-sm text-slate-700">
                </div>
            @endif

            <div>
                <label class="text-xs font-medium text-slate-600 mb-1 block">Jumlah Pinjam</label>
                <input type="number" name="jumlah" min="1" required
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300">
                <p id="infoStok" class="text-xs text-slate-400 mt-1"></p>
            </div>

            <div>
                <label class="text-xs font-medium text-slate-600 mb-1 block">Keperluan</label>
                <textarea name="keperluan" required rows="3"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"></textarea>
            </div>

            <div class="flex gap-2 pt-1">
                <button type="submit"
                    class="flex-1 bg-slate-800 hover:bg-slate-700 text-white py-2 rounded-lg text-sm transition">
                    Kirim Pengajuan
                </button>
                <button type="button" onclick="closeModal()"
                    class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 py-2 rounded-lg text-sm transition">
                    Batal
                </button>
            </div>
        </form>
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

        function openModal(id, nama, stok) {
            document.getElementById('alat_id').value = id;
            document.getElementById('namaAlat').value = nama;
            document.getElementById('modalPeminjaman').dataset.stok = stok;

            // Atur max jumlah input sesuai stok
            const jumlahInput = document.querySelector('input[name="jumlah"]');
            jumlahInput.max = stok;
            jumlahInput.value = '';

            // Tampilkan info stok tersedia
            document.getElementById('infoStok').textContent = 'Stok tersedia: ' + stok;

            document.getElementById('modalPeminjaman').classList.remove('hidden');
            document.getElementById('modalPeminjaman').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('modalPeminjaman').classList.add('hidden');
            document.getElementById('modalPeminjaman').classList.remove('flex');
        }

        // Validasi saat submit
        document.querySelector('#modalPeminjaman form').addEventListener('submit', function(e) {
            const jumlah = parseInt(document.querySelector('input[name="jumlah"]').value);
            const stok = parseInt(document.getElementById('modalPeminjaman').dataset.stok);

            if (!jumlah || jumlah < 1) {
                e.preventDefault();
                alert('Jumlah pinjam minimal 1.');
                return;
            }

            if (jumlah > stok) {
                e.preventDefault();
                alert('Jumlah melebihi stok tersedia! Stok saat ini: ' + stok);
                return;
            }
        });

        function filterAlat() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const kategori = document.getElementById('kategoriFilter').value;
            document.querySelectorAll('.alat-card').forEach(card => {
                const nama = card.getAttribute('data-nama');
                const kat = card.getAttribute('data-kategori');
                const cocok = nama.includes(search) && (kategori === '' || kat === kategori);
                card.style.display = cocok ? 'block' : 'none';
            });
        }
    </script>

</body>

</html>
