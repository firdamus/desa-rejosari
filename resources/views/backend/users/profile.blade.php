@extends('backend.layouts.app')

@section('title', 'Profil & Ganti Kata Sandi — Admin')
@section('heading', 'Profil Akun & Keamanan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <form action="{{ route('admin.profile.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-5">
        @csrf @method('PUT')
        <div class="border-b border-slate-300 pb-4">
            <h2 class="font-extrabold text-slate-900 text-base">Informasi Profil Saya</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama tampilan, username, dan email akun Anda.</p>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Username</label>
            <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>

        <div class="pt-3 border-t border-slate-300">
            <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>

    <form action="{{ route('admin.profile.password') }}" method="POST" class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-5">
        @csrf @method('PUT')
        <div class="border-b border-slate-300 pb-4">
            <h2 class="font-extrabold text-slate-900 text-base">Ganti Kata Sandi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan kata sandi minimal 8 karakter yang kuat dan aman.</p>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kata Sandi Saat Ini</label>
            <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kata Sandi Baru (Minimal 8 karakter)</label>
            <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required minlength="8" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>

        <div class="pt-3 border-t border-slate-300">
            <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold rounded-xl text-xs cursor-pointer">
                Perbarui Kata Sandi
            </button>
        </div>
    </form>
</div>
@endsection
