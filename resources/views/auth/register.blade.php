<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register | Aplikasi Peminjaman Alat Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">

        <!-- LOGO + APP NAME -->
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                 alt="Logo" class="w-20 h-20 mb-2">

            <h1 class="text-xl font-bold text-slate-800">
                Peminjaman Alat Sekolah
            </h1>
        </div>

        <h2 class="text-lg font-semibold text-center text-slate-700 mb-4">
            Registrasi
        </h2>

        <form method="POST" action="/register" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Lengkap
                </label>
                <input type="text" name="name" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-600"
                    placeholder="Nama lengkap">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Status Peminjam
                </label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg"
                    onchange="toggleForm()" required>
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                </select>
            </div>

            <div id="form-siswa">
                <div>
                    <label>NISN</label>
                    <input type="text" name="nisn" class="w-full border px-4 py-2">
                </div>

                <div>
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="w-full border px-4 py-2">
                </div>
            </div>

            <div id="form-guru" class="hidden">
                <div>
                    <label>NIP</label>
                    <input type="text" name="nip" class="w-full border px-4 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input type="email" name="email" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-600"
                    placeholder="contoh@email.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input type="password" name="password" required minlength="6"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-600"
                    placeholder="******">
            </div>

            <button type="submit"
                class="w-full bg-slate-800 text-white py-2 rounded-lg hover:bg-slate-700 transition">
                Register
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            Sudah punya akun?
            <a href="/login" class="text-slate-700 font-medium hover:underline">
                Login di sini
            </a>
        </p>

        <p class="text-center text-xs text-slate-400 mt-2">
            © {{ date('Y') }} Aplikasi Peminjaman Alat Sekolah
        </p>

    </div>

    <script>
        function toggleForm() {
            let status = document.getElementById('status').value;
            let siswa = document.getElementById('form-siswa');
            let guru = document.getElementById('form-guru');

            if (status === 'siswa') {
                siswa.classList.remove('hidden');
                guru.classList.add('hidden');
            } else {
                guru.classList.remove('hidden');
                siswa.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
