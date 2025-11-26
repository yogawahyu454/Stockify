@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="max-w-lg mx-auto bg-white/10 backdrop-blur-lg border border-gray-700 rounded-2xl shadow-2xl p-8 text-gray-200 animate-fade-up">
    <h2 class="text-2xl font-bold mb-6 text-center flex items-center justify-center gap-2 text-white">
        ➕ Tambah Pengguna
    </h2>

    {{-- Form Tambah Pengguna --}}
    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Nama --}}
        <div>
            <label class="block text-sm font-semibold mb-1 text-gray-300">Nama</label>
            <input type="text" name="name"
                class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                required>
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-semibold mb-1 text-gray-300">Email</label>
            <input type="email" name="email"
                class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                required>
        </div>

        {{-- Password --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-300">Password</label>
                <input type="password" name="password"
                    class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                    required>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-300">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                    required>
            </div>
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-semibold mb-1 text-gray-300">Role</label>
            <select name="role"
                class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                required>
                <option value="admin">Admin</option>
                <option value="manager">Manager</option>
                <option value="staff">Staff</option>
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-semibold mb-1 text-gray-300">Status</label>
            <select name="status"
                class="w-full rounded-lg px-3 py-2 bg-gray-900/70 border border-gray-700 text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        {{-- Tombol Simpan --}}
        <div class="pt-4">
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-semibold py-2 rounded-lg shadow-lg hover:shadow-purple-500/30 transition-all duration-300">
                💾 Simpan Pengguna
            </button>
        </div>
    </form>
</div>

{{-- Efek animasi --}}
<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
        animation: fadeUp 0.6s ease-out;
    }
</style>
@endsection
