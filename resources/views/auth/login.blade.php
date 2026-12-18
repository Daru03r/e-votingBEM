@extends('layouts.app')

@section('title', 'Portal Login — ' . $electionSetting->title)
@section('bodyClass', 'min-h-screen bg-slate-950 antialiased selection:bg-indigo-600 selection:text-white')

@section('content')
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Panel Kiri: Identitas Kampus & Info PEMIRA -->
        <section class="relative lg:col-span-7 flex flex-col justify-between p-5 sm:p-10 lg:p-14 overflow-hidden text-white">
            <div class="absolute inset-0 bg-cover bg-center"
                 style="background-image: url('{{ asset('images/campus-bg.jpg') }}');"
                 aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-indigo-950/80 to-slate-900/70" aria-hidden="true"></div>

            <!-- Header Institusi -->
            <div class="relative z-10 flex flex-col items-start sm:flex-row sm:items-center gap-3 sm:gap-4">
                <div class="p-1.5 sm:p-2 rounded-xl bg-white/95 shadow-lg shrink-0">
                    <img src="{{ asset('images/logo2.png') }}"
                         alt="Logo {{ $electionSetting->institutionName() }}"
                         class="h-7 sm:h-9 w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-xs font-bold uppercase tracking-widest text-amber-300 leading-snug">
                        {{ $electionSetting->organizerName() }}
                    </p>
                </div>
            </div>

            <!-- Hero Tengah -->
            <div class="relative z-10 my-4 lg:my-0 max-w-xl space-y-3 sm:space-y-5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-white border border-white/25 backdrop-blur-md">
                        {{ $electionSetting->periodLabel() }}
                    </span>

                    @if ($votingStatus['open'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-200 border border-emerald-400/40">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            {{ $votingStatus['label'] }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-200 border border-amber-400/40 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            {{ $votingStatus['label'] }}
                        </span>
                    @endif
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-[1.15]">
                    {{ $electionSetting->title }}
                </h1>

                <p class="hidden sm:block text-sm sm:text-base text-slate-200 leading-relaxed">
                    Sistem pemungutan suara elektronik resmi kampus untuk menentukan pemimpin Badan Eksekutif Mahasiswa secara transparan, aman, dan akuntabel.
                </p>
            </div>

            <!-- Pilar Pemilihan Kampus -->
            <div class="relative z-10 hidden sm:grid grid-cols-3 gap-3.5 max-w-2xl">
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md">
                    <p class="text-xs font-extrabold text-amber-300 uppercase tracking-wider">LUBER</p>
                    <p class="text-xs text-slate-200 mt-1 leading-relaxed">Langsung, Umum, Bebas & Rahasia.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md">
                    <p class="text-xs font-extrabold text-emerald-300 uppercase tracking-wider">JURDIL</p>
                    <p class="text-xs text-slate-200 mt-1 leading-relaxed">Jujur, Adil, dan terverifikasi sistem.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md">
                    <p class="text-xs font-extrabold text-indigo-300 uppercase tracking-wider">1 NIM • 1 SUARA</p>
                    <p class="text-xs text-slate-200 mt-1 leading-relaxed">Akun otomatis terkunci setelah memilih.</p>
                </div>
            </div>
        </section>

        <!-- Panel Kanan: Form Login -->
        <section class="lg:col-span-5 bg-white flex items-center justify-center p-6 sm:p-10 lg:p-14">
            <div class="w-full max-w-md space-y-7">
                <div>
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-indigo-600 mb-1.5">
                        Portal Pemilih & Panitia
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Masuk Bilik Suara
                    </h2>
                    <p class="text-sm text-slate-500 mt-1.5">
                        Gunakan NIM dan password yang telah terdaftar pada Daftar Pemilih Tetap (DPT).
                    </p>
                </div>

                @if (! $votingStatus['open'])
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 leading-relaxed space-y-1.5">
                        <strong class="block font-bold">{{ $votingStatus['label'] }}</strong>
                        <p>{{ $votingStatus['reason'] }}</p>
                        @if ($votingStatus['code'] === 'upcoming' && $electionSetting->voting_start_at)
                            <p class="font-bold text-indigo-700" id="loginCountdown" data-target-ts="{{ $electionSetting->voting_start_at->timestamp * 1000 }}">
                                Halaman akan otomatis dimuat ulang saat voting dibuka...
                            </p>
                        @endif
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nim" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            NIM atau Nama Lengkap
                        </label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required autofocus
                               placeholder="Masukkan NIM atau Nama Anda"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 text-sm transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Password / Token
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                   placeholder="Masukkan password"
                                   class="w-full px-4 py-3 pr-14 rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-900 text-sm transition">
                            <button type="button" onclick="togglePassword()"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-xs font-bold text-slate-500 hover:text-indigo-600 cursor-pointer">
                                <span id="togglePasswordText">Lihat</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white font-semibold py-3 px-4 rounded-lg border border-slate-900 transition-colors cursor-pointer text-sm flex items-center justify-center gap-2">
                        <span>Masuk ke Bilik Suara</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>

                <div class="pt-5 border-t border-slate-100 text-xs text-slate-400 space-y-1">
                    <p><strong>Pemilihan BEM:</strong> login dengan NIM/Nama & password biasa.</p>
                    <p><strong>Pemilihan Ketua MPM:</strong> gunakan <strong>Token Khusus MPM</strong> yang diberikan panitia KPUM.</p>
                    <p>Mengalami kendala login? Hubungi <strong class="text-slate-600">{{ $electionSetting->organizerName() }}</strong>.</p>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const label = document.getElementById('togglePasswordText');
        if (input.type === 'password') {
            input.type = 'text';
            label.textContent = 'Tutup';
        } else {
            input.type = 'password';
            label.textContent = 'Lihat';
        }
    }

    (function initScheduledRefresh() {
        const el = document.getElementById('loginCountdown');
        if (!el) return;
        const targetTs = Number(el.dataset.targetTs);
        if (!targetTs) return;

        function tick() {
            const diff = targetTs - Date.now();
            if (diff <= 0) {
                el.textContent = 'Waktu voting dimulai, memuat ulang halaman...';
                window.location.reload();
                return;
            }
            const totalSec = Math.floor(diff / 1000);
            const hrs = String(Math.floor(totalSec / 3600)).padStart(2, '0');
            const mins = String(Math.floor((totalSec % 3600) / 60)).padStart(2, '0');
            const secs = String(totalSec % 60).padStart(2, '0');
            el.textContent = `Dibuka dalam ${hrs}:${mins}:${secs} (otomatis refresh)`;
        }

        tick();
        setInterval(tick, 1000);
    })();

    (function initVotingEndRefresh() {
        const endTs = @json($votingStatus['code'] === 'open' && $electionSetting->voting_end_at ? $electionSetting->voting_end_at->timestamp * 1000 : null);
        if (!endTs) return;

        setInterval(() => {
            if (Date.now() >= endTs) {
                window.location.reload();
            }
        }, 5000);
    })();
</script>
@endpush
