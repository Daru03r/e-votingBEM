@extends('layouts.app')

@section('title', 'Ubah Password — E-Voting BEM')

@section('content')
    <header class="bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-30 shadow-sm">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-1.5 rounded-lg bg-white">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="h-7 w-auto object-contain">
                </div>
                <div>
                    <p class="text-sm font-bold text-white">Keamanan Akun</p>
                    <p class="text-[11px] text-slate-300">{{ auth()->user()->name }} ({{ auth()->user()->nim }})</p>
                </div>
            </div>

            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-900 bg-white hover:bg-slate-100 transition-colors">
                ← Kembali
            </a>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center px-4 py-10">
        <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
            <h1 class="text-xl font-extrabold text-slate-900">Ubah Password</h1>
            <p class="text-xs text-slate-500 mt-1 mb-6">
                Gunakan password yang kuat dan tidak mudah ditebak (minimal 6 karakter).
            </p>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password Saat Ini
                    </label>
                    <input type="password" id="current_password" name="current_password" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password Baru
                    </label>
                    <input type="password" id="password" name="password" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                       class="px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 transition-colors cursor-pointer">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
