@extends('backend.layouts.app')

@section('title', 'Kelola Akun Admin — Admin')
@section('heading', 'Manajemen Akun Administrator')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Administrator ({{ $users->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / email..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Cari</button>
            </form>
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
                + Tambah Admin
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Dibuat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $u)
                    <tr>
                        <td class="px-4 py-3 font-bold text-gray-900">
                            {{ $u->name }}
                            @if(auth()->id() === $u->id)
                                <span class="ml-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] rounded font-bold">Anda</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono text-gray-600">{{ '@' . $u->username }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $u->email }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $u->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            @if(auth()->id() !== $u->id)
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada akun admin ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
