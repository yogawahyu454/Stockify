@extends('layouts.admin')

@section('title','Pengaturan')

@section('content')
<div class="p-6 space-y-8 text-gray-200">

    {{-- Header --}}
    <h1 class="text-2xl font-bold text-white flex items-center gap-2">
        ⚙️ Pengaturan Aplikasi
    </h1>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-3 bg-green-500/20 text-green-300 border border-green-600 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Card Pengaturan --}}
    <div class="bg-white/10 backdrop-blur-md border border-gray-700 p-6 rounded-xl shadow-lg space-y-6">

        <h2 class="text-lg font-semibold text-purple-300 flex items-center gap-2">🌐 Umum</h2>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Nama Aplikasi --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Nama Aplikasi</label>
                <input type="text" name="app_name"
                       value="{{ old('app_name', $settings['app_name'] ?? '') }}"
                       class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- Logo --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Logo</label>
                <input type="file" name="app_logo"
                       class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 cursor-pointer">
                @if(!empty($settings['app_logo']))
                    <img src="{{ asset('storage/'.$settings['app_logo']) }}" alt="Logo"
                         class="h-16 mt-3 rounded-lg border border-gray-700 shadow-md">
                @endif
            </div>

            {{-- Tema Mode --}}
            <div class="flex items-center justify-between py-2">
                <label class="text-sm font-medium text-gray-400">Tema</label>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="dark_mode" value="1" class="sr-only peer"
                           {{ ($settings['dark_mode'] ?? false) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-700 rounded-full relative peer peer-checked:bg-indigo-600
                                after:content-[''] after:absolute after:top-0.5 after:left-[2px]
                                after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                peer-checked:after:translate-x-full"></div>
                    <span class="ml-3 text-gray-300">Dark Mode</span>
                </label>
            </div>

            {{-- Tagline --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">Tagline</label>
                <input type="text" name="tagline"
                       value="{{ old('tagline', $settings['tagline'] ?? '') }}"
                       class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>

            {{-- Informasi Perusahaan --}}
            <div class="space-y-3">
                <h2 class="text-lg font-semibold text-purple-300 flex items-center gap-2 mt-6">🏢 Informasi Perusahaan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Email</label>
                        <input type="email" name="company_email"
                               value="{{ old('company_email', $settings['company_email'] ?? '') }}"
                               class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Telepon</label>
                        <input type="text" name="company_phone"
                               value="{{ old('company_phone', $settings['company_phone'] ?? '') }}"
                               class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-400 mb-1">Alamat</label>
                        <textarea name="company_address" rows="2"
                                  class="w-full bg-gray-900/70 border border-gray-700 text-gray-100 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4">
                <button type="reset"
                        class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-200 rounded-lg transition-all duration-200">
                    🔄 Reset
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-500 hover:to-emerald-400 text-white rounded-lg shadow-lg hover:shadow-emerald-500/30 transition-all duration-300">
                    💾 Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
