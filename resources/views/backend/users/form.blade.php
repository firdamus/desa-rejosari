@extends('backend.layouts.app')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Akun Admin — Admin')
@section('heading', $user->exists ? 'Edit Akun Administrator' : 'Tambah Akun Administrator')

@section('content')
<form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
      method="POST"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-3xl space-y-5">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $user->exists ? 'Perbarui Akun Admin' : 'Tambah Akun Admin Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola akses masuk panel administrasi Pemerintah Desa.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Lengkap</label>
        <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Username</label>
            <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                Kata Sandi {{ $user->exists ? '(Opsional jika tidak diubah)' : '' }}
            </label>
            <input type="password" name="password" @required(! $user->exists) minlength="8" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" @required(! $user->exists) minlength="8" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Akun</button>
        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
