<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Panel Admin — Portal Resmi Desa Rejosari</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-crisp min-h-screen bg-gradient-to-br from-emerald-950 via-[#144722] to-emerald-900 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-emerald-900/10 overflow-hidden">
        <div class="bg-gradient-to-r from-[#1a5c2a] to-emerald-800 px-8 py-7 text-center text-white space-y-2.5">
            <div class="h-16 w-16 mx-auto rounded-2xl bg-white/15 backdrop-blur-sm p-2.5 flex items-center justify-center shadow-inner">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Desa Rejosari" class="h-full w-full object-contain" />
            </div>
            <div>
                <h1 class="text-xl font-black tracking-tight">Panel Administrasi Desa</h1>
                <p class="text-xs text-emerald-100/90 mt-1">Sistem Informasi &amp; Tata Kelola Pemerintah Desa Rejosari</p>
            </div>
        </div>

        <div class="p-8 space-y-6">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl px-4 py-3 font-medium flex items-center gap-2.5">
                    <svg class="h-4 w-4 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5" for="login">
                        Username atau Email
                    </label>
                    <input id="login"
                           type="text"
                           name="login"
                           required
                           autofocus
                           autocomplete="username"
                           value="{{ old('login') }}"
                           placeholder="Masukkan username atau email admin"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5c2a]/30 focus:border-[#1a5c2a] transition-all" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5" for="password">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="w-full px-4 py-3 pr-11 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5c2a]/30 focus:border-[#1a5c2a] transition-all" />
                        <button type="button"
                                id="toggle-password"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 px-3.5 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-gray-600 select-none cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#1a5c2a] focus:ring-[#1a5c2a]">
                    <span>Pertahankan sesi masuk pada perangkat ini</span>
                </label>

                <button type="submit"
                        class="w-full py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all cursor-pointer">
                    Masuk ke Panel Admin
                </button>
            </form>

            <div class="pt-4 border-t border-gray-100 text-center">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#1a5c2a] hover:underline">
                    &larr; Kembali ke Portal Publik Desa Rejosari
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', () => {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
