<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Aplikasi Peminjaman Alat Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg
                p-6 sm:p-8">

        <!-- LOGO + APP NAME -->
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('images/logo.png') }}"
                 class="w-16 h-16 sm:w-20 sm:h-20 mb-2">

            <h1 class="text-lg sm:text-xl font-bold text-slate-800 text-center">
                Peminjaman Alat Sekolah
            </h1>
        </div>

        <h2 class="text-base sm:text-lg font-semibold text-center text-slate-700 mb-4">
            Login
        </h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 text-sm p-3 rounded mb-4 text-center">
                Email atau password salah.
            </div>
        @endif

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input type="email" name="email" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-600 text-sm sm:text-base"
                    placeholder="contoh@email.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-600 text-sm sm:text-base"
                    placeholder="******">
            </div>

            <button type="submit"
                class="w-full bg-slate-800 text-white py-2 rounded-lg hover:bg-slate-700 text-sm sm:text-base">
                Login
            </button>

            <a href="/register"
                class="block w-full text-center border border-slate-800 text-slate-800 py-2 rounded-lg hover:bg-slate-100 text-sm sm:text-base">
                Register
            </a>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} Aplikasi Peminjaman Alat Sekolah
        </p>

    </div>

</body>
</html>
