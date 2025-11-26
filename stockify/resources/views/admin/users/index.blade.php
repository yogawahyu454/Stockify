@extends('layouts.admin')

@section('title','Pengguna')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-white flex items-center gap-2">
            👤 Manajemen Pengguna
        </h1>
        <a href="{{ route('admin.users.create') }}"
           class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-green-500/30 transition-all duration-300">
            ➕ Tambah Pengguna
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-3 bg-green-500/20 text-green-300 border border-green-500/40 rounded-lg shadow-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Pengguna --}}
    <div class="table-wrapper bg-white/5 backdrop-blur-lg border border-gray-700 rounded-xl shadow-xl overflow-hidden">
        <table class="w-full border-collapse text-gray-200">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white uppercase text-sm">
                <tr>
                    <th class="p-3 text-left">👤 Nama</th>
                    <th class="p-3 text-left">📧 Email</th>
                    <th class="p-3 text-left">🛡️ Role</th>
                    <th class="p-3 text-left">✅ Status</th>
                    <th class="p-3 text-left">⚙️ Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr class="border-b border-gray-700 hover:bg-white/10 transition">
                    <td class="p-3 font-medium"> {{ $u->name }}</td>
                    <td class="p-3"> {{ $u->email }}</td>
                    <td class="p-3"> {{ ucfirst($u->role) }}</td>
                    <td class="p-3">
                        @if(strtolower($u->status) === 'aktif')
                            <span class="badge success bg-green-500/20 text-green-400 px-2 py-1 rounded-full text-xs font-semibold">
                                 Aktif
                            </span>
                        @else
                            <span class="badge danger bg-red-500/20 text-red-400 px-2 py-1 rounded-full text-xs font-semibold">
                                 Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="p-3 space-x-3">
                        <a href="{{ route('admin.users.edit', $u) }}" 
                           class="text-blue-400 hover:text-blue-300 transition">✏️ Edit</a>
                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 transition"
                                    onclick="return confirm('🗑️ Yakin hapus user ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray-400 py-6">
                        🙁 Belum ada pengguna.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 text-gray-400">
        {{ $users->links() }}
    </div>
</div>

{{-- Style tambahan --}}
<style>
    .table-wrapper {
        box-shadow: 0 0 25px rgba(139,92,246,0.15);
        transition: box-shadow 0.4s ease;
    }
    .table-wrapper:hover {
        box-shadow: 0 0 35px rgba(139,92,246,0.25);
    }
</style>
@endsection
