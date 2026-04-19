{{-- <aside class="w-64 bg-slate-900 text-white h-screen fixed"> --}}

    <div class="p-4 font-bold text-lg border-b border-slate-700">
        Peminjaman Alat
    </div>

    <ul class="space-y-2 px-4 mt-4 text-sm">

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/admin/dashboard">Dashboard</a>
            </li>
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/admin/user">Data User</a>
            </li>
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/admin/alat">Data Alat</a>
            </li>
        @endif

        {{-- PETUGAS --}}
        @if(auth()->user()->role === 'petugas')
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/petugas/monitoring">Monitoring</a>
            </li>
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/petugas/riwayat">Riwayat</a>
            </li>
        @endif

        {{-- PEMINJAM --}}
        @if(auth()->user()->role === 'peminjam')
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/peminjam/alat">Daftar Alat</a>
            </li>
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/peminjam/pengajuan">Pengajuan Peminjaman</a>
            </li>
            <li class="p-2 rounded hover:bg-slate-700">
                <a href="/peminjam/riwayat">Riwayat Peminjaman</a>
            </li>
        @endif

        <li class="p-2 rounded hover:bg-slate-700">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full text-left">Logout</button>
            </form>
        </li>

    </ul>
{{-- </aside> --}}
