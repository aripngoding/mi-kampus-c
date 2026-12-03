<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Home - MI Kampus-C</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen relative bg-green-950 flex items-center justify-center p-4">
    <img src="{{ asset('images/gedung-sekolah.jpg') }}" alt="Gedung MI Kampus-C" class="fixed inset-0 w-full h-full object-cover">
    <div class="fixed inset-0 bg-gradient-to-br from-green-950/90 via-green-900/85 to-green-800/80"></div>

    <div class="relative z-10 w-full max-w-md">
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo MI Kampus-C" class="w-20 h-20 object-contain mx-auto mb-3 drop-shadow-lg">
            <h1 class="text-2xl font-extrabold text-white">Daftar Akun Dashboard Home</h1>
            <p class="text-green-200 text-sm mt-1">Buat akun untuk mengakses beranda & PPDB MI Kampus-C</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-200 outline-none transition text-sm"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="email@contoh.com"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-200 outline-none transition text-sm"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-200 outline-none transition text-sm"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi kata sandi"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-200 outline-none transition text-sm"
                    >
                </div>

                <button type="submit" class="w-full py-3 rounded-xl font-bold text-white bg-green-800 hover:bg-green-900 transition shadow-md cursor-pointer">
                    Daftar & Masuk ke Home
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-gray-100 text-center text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-green-700 font-semibold hover:underline">Kembali ke Login</a>
            </div>
        </div>
    </div>
</body>
</html>
