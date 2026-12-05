@extends('backend.layouts.app')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Akun Admin — Admin')
@section('heading', $user->exists ? 'Edit Akun Administrator' : 'Tambah Akun Administrator')

@section('content')
<form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
      method="POST"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-2xl space-y-4">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
        <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Username</label>
            <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                Kata Sandi {{ $user->exists ? '(Opsional jika tidak diubah)' : '' }}
            </label>
            <input type="password" name="password" @required(! $user->exists) minlength="8" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" @required(! $user->exists) minlength="8" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Akun</button>
        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
