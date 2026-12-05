@extends('backend.layouts.app')

@section('title', 'Profil & Ganti Kata Sandi — Admin')
@section('heading', 'Profil Akun & Keamanan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <form action="{{ route('admin.profile.update') }}" method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 space-y-4">
        @csrf @method('PUT')
        <h2 class="font-extrabold text-gray-900 text-sm border-b border-gray-100 pb-3">Informasi Profil Saya</h2>

        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Username</label>
            <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>

        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">
            Simpan Perubahan Profil
        </button>
    </form>

    <form action="{{ route('admin.profile.password') }}" method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 space-y-4">
        @csrf @method('PUT')
        <h2 class="font-extrabold text-gray-900 text-sm border-b border-gray-100 pb-3">Ganti Kata Sandi</h2>

        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kata Sandi Saat Ini</label>
            <input type="password" name="current_password" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kata Sandi Baru (Minimal 8 karakter)</label>
            <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required minlength="8" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>

        <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold rounded-xl text-xs cursor-pointer">
            Perbarui Kata Sandi
        </button>
    </form>
</div>
@endsection
