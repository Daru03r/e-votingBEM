@extends('layouts.app')

@section('title', 'Terima Kasih Telah Memilih — ' . $electionSetting->title)
@section('bodyClass', 'min-h-screen flex items-center justify-center px-4 py-8 sm:py-10 antialiased relative')

@section('content')
    <!-- Background Kampus + Overlay -->
    <div class="fixed inset-0 -z-20 bg-cover bg-center"
         style="background-image: url('{{ asset('images/campus-bg.jpg') }}');"
         aria-hidden="true"></div>
    <div class="fixed inset-0 -z-10 bg-gradient-to-b from-slate-950/80 via-indigo-950/65 to-slate-950/85 backdrop-blur-[2px]" aria-hidden="true"></div>

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 p-5 sm:p-8 text-center space-y-4 sm:space-y-5">
        <div class="flex flex-col sm:flex-row items-center justify-center gap-2 sm:gap-3 pb-4 border-b border-slate-100">
            <img src="{{ asset('images/logo2.png') }}"
                 alt="Logo KPUM"
                 class="h-7 sm:h-8 w-auto object-contain shrink-0">
            <div class="text-center sm:text-left">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-700">{{ $electionSetting->organizerName() }}</p>
                <p class="text-xs font-semibold text-slate-500">{{ $electionSetting->periodLabel() }}</p>
            </div>
        </div>

        <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-emerald-100 text-emerald-600 text-2xl sm:text-3xl font-bold shadow-sm">
            ✓
        </div>

        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-2">
                Bukti Partisipasi Sah
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Suara Anda Telah Tercatat</h1>
            <p class="text-slate-600 text-xs sm:text-sm mt-2 leading-relaxed">
                Terima kasih telah menggunakan hak pilih Anda dalam <strong>{{ session('vote_election_label', $electionSetting->title) }}</strong>.
            </p>
        </div>

        <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-2 text-left">
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5 sm:gap-2">
                <span class="font-semibold text-slate-500">Waktu Tercatat</span>
                <span class="font-bold text-slate-800">{{ session('vote_receipt_time', now()->translatedFormat('d F Y, H:i:s') . ' WIB') }}</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5 sm:gap-2 pt-1.5 sm:pt-0 border-t sm:border-t-0 border-slate-200/60">
                <span class="font-semibold text-slate-500">Status Sesi & Akun</span>
                <span class="font-bold text-emerald-700">Logout Otomatis & Terkunci</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5 sm:gap-2 pt-1.5 sm:pt-0 border-t sm:border-t-0 border-slate-200/60">
                <span class="font-semibold text-slate-500">Kerahasiaan</span>
                <span class="font-bold text-slate-800">Terjamin (Asas Rahasia)</span>
            </div>
        </div>

        <a href="{{ route('login') }}"
           class="inline-block w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm py-3 px-4 rounded-lg transition-colors">
            Kembali ke Portal Login
        </a>
    </div>
@endsection
