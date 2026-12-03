<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - MI Kampus-C</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen relative bg-green-950 flex items-center justify-center p-4">
    <img src="{{ asset('images/gedung-sekolah.jpg') }}" alt="Gedung MI Kampus-C" class="fixed inset-0 w-full h-full object-cover">
    <div class="fixed inset-0 bg-gradient-to-br from-green-950/90 via-green-900/85 to-green-800/80"></div>

    <div class="relative z-10 w-full max-w-md">
        {{-- Header Logo --}}
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Logo MI Kampus-C" class="w-20 h-20 object-contain mx-auto mb-3 drop-shadow-lg">
            <h1 class="text-2xl font-extrabold text-white">Portal Login MI Kampus-C</h1>
            <p class="text-green-200 text-sm mt-1">Pilih tujuan dashboard untuk masuk ke sistem</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            @php
                $activeTarget = old('login_target', request('target', 'home'));
                if (! in_array($activeTarget, ['home', 'admin'], true)) {
                    $activeTarget = 'home';
                }
            @endphp

            {{-- Tab Switcher: Dashboard Home vs Dashboard Admin --}}
            <div class="grid grid-cols-2 bg-gray-100 p-1.5 gap-1.5">
                <button
                    type="button"
                    id="tab-home"
                    onclick="switchLoginTarget('home')"
                    class="py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 {{ $activeTarget === 'home' ? 'bg-green-800 text-white shadow' : 'text-gray-600 hover:text-green-800' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard Home</span>
                </button>
                <button
                    type="button"
                    id="tab-admin"
                    onclick="switchLoginTarget('admin')"
                    class="py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 {{ $activeTarget === 'admin' ? 'bg-amber-600 text-white shadow' : 'text-gray-600 hover:text-amber-700' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Dashboard Admin</span>
                </button>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Mode Description --}}
                <div id="mode-banner" class="mb-5 p-3 rounded-xl border text-xs leading-relaxed {{ $activeTarget === 'admin' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-green-50 border-green-200 text-green-900' }}">
                    @if ($activeTarget === 'admin')
                        <strong>Mode Dashboard Admin:</strong> Khusus pengelola / admin sekolah untuk mengelola data PPDB dan galeri di panel <code>/admin</code>.
                    @else
                        <strong>Mode Dashboard Home:</strong> Untuk siswa, orang tua, dan pengguna mengakses halaman beranda, profil, galeri, serta pendaftaran PPDB.
                    @endif
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="login_target" id="login_target" value="{{ $activeTarget }}">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@mi-kampus-c.sch.id"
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
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-200 outline-none transition text-sm"
                        >
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-gray-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-700 focus:ring-green-500" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        id="submit-btn"
                        class="w-full py-3 rounded-xl font-bold text-white transition shadow-md cursor-pointer {{ $activeTarget === 'admin' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-green-800 hover:bg-green-900' }}"
                    >
                        {{ $activeTarget === 'admin' ? 'Masuk ke Dashboard Admin' : 'Masuk ke Dashboard Home' }}
                    </button>
                </form>

                {{-- Register Link (Home only) --}}
                <div id="register-section" class="mt-5 pt-4 border-t border-gray-100 text-center text-sm text-gray-600 {{ $activeTarget === 'admin' ? 'hidden' : '' }}">
                    Belum punya akun Home?
                    <a href="{{ route('register') }}" class="text-green-700 font-semibold hover:underline">Daftar di sini</a>
                </div>

                {{-- Info Akun Default --}}
                <div class="mt-4 p-3 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-600 space-y-1">
                    <p class="font-semibold text-gray-700">Akun Default:</p>
                    <p id="hint-home" class="{{ $activeTarget === 'admin' ? 'hidden' : '' }}">
                        Home: <code>user@mi-kampus-c.sch.id</code> / <code>password</code>
                    </p>
                    <p id="hint-admin" class="{{ $activeTarget === 'admin' ? '' : 'hidden' }}">
                        Admin: <code>admin@mi-kampus-c.sch.id</code> / <code>password</code>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchLoginTarget(target) {
            const targetInput = document.getElementById('login_target');
            const tabHome = document.getElementById('tab-home');
            const tabAdmin = document.getElementById('tab-admin');
            const banner = document.getElementById('mode-banner');
            const submitBtn = document.getElementById('submit-btn');
            const registerSection = document.getElementById('register-section');
            const hintHome = document.getElementById('hint-home');
            const hintAdmin = document.getElementById('hint-admin');

            targetInput.value = target;

            if (target === 'admin') {
                tabAdmin.className = 'py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 bg-amber-600 text-white shadow';
                tabHome.className = 'py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 text-gray-600 hover:text-green-800';
                banner.className = 'mb-5 p-3 rounded-xl border text-xs leading-relaxed bg-amber-50 border-amber-200 text-amber-900';
                banner.innerHTML = '<strong>Mode Dashboard Admin:</strong> Khusus pengelola / admin sekolah untuk mengelola data PPDB dan galeri di panel <code>/admin</code>.';
                submitBtn.className = 'w-full py-3 rounded-xl font-bold text-white transition shadow-md cursor-pointer bg-amber-600 hover:bg-amber-700';
                submitBtn.textContent = 'Masuk ke Dashboard Admin';
                registerSection.classList.add('hidden');
                hintHome.classList.add('hidden');
                hintAdmin.classList.remove('hidden');
            } else {
                tabHome.className = 'py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 bg-green-800 text-white shadow';
                tabAdmin.className = 'py-2.5 px-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 text-gray-600 hover:text-amber-700';
                banner.className = 'mb-5 p-3 rounded-xl border text-xs leading-relaxed bg-green-50 border-green-200 text-green-900';
                banner.innerHTML = '<strong>Mode Dashboard Home:</strong> Untuk siswa, orang tua, dan pengguna mengakses halaman beranda, profil, galeri, serta pendaftaran PPDB.';
                submitBtn.className = 'w-full py-3 rounded-xl font-bold text-white transition shadow-md cursor-pointer bg-green-800 hover:bg-green-900';
                submitBtn.textContent = 'Masuk ke Dashboard Home';
                registerSection.classList.remove('hidden');
                hintHome.classList.remove('hidden');
                hintAdmin.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
