@extends('layouts.app')

@section('title', 'Berita Acara Hasil E-Voting — ' . $electionSetting->title)
@section('bodyClass', 'bg-white text-slate-900 min-h-screen antialiased')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-8 space-y-8">
        <!-- Toolbar Cetak -->
        <div class="no-print flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                ← Kembali ke Panel Admin
            </a>
            <button type="button" onclick="window.print()"
                    class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- Kop Berita Acara -->
        <header class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 border-b-2 border-slate-900 pb-5">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo {{ $electionSetting->institutionName() }}" class="h-9 sm:h-11 w-auto object-contain shrink-0">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                    {{ $electionSetting->organizerName() }}
                </p>
                <h1 class="text-xl font-extrabold text-slate-900">Berita Acara Rekapitulasi Hasil Suara</h1>
                <p class="text-sm text-slate-600">{{ $electionSetting->title }} ({{ $electionSetting->periodLabel() }})</p>
            </div>
        </header>

        <!-- Ringkasan DPT -->
        <section class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl border border-slate-200">
                <p class="text-[11px] font-bold uppercase text-slate-500">Total DPT</p>
                <p class="text-xl font-extrabold mt-1">{{ $totalVoters }}</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200">
                <p class="text-[11px] font-bold uppercase text-slate-500">Sudah Memilih</p>
                <p class="text-xl font-extrabold mt-1">{{ $votedCount }}</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200">
                <p class="text-[11px] font-bold uppercase text-slate-500">Belum Memilih</p>
                <p class="text-xl font-extrabold mt-1">{{ $notVotedCount }}</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200">
                <p class="text-[11px] font-bold uppercase text-slate-500">Partisipasi</p>
                <p class="text-xl font-extrabold mt-1">{{ $participationRate }}%</p>
            </div>
        </section>

        <!-- Tabel Perolehan Suara -->
        <section>
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-700 mb-3">Rincian Perolehan Suara Pasangan Calon</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse border border-slate-300 text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="border border-slate-300 py-2.5 px-4">No. Urut</th>
                        <th class="border border-slate-300 py-2.5 px-4">Pasangan Calon</th>
                        <th class="border border-slate-300 py-2.5 px-4 text-right">Perolehan Suara</th>
                        <th class="border border-slate-300 py-2.5 px-4 text-right">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $candidate)
                        @php
                            $pct = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                        @endphp
                        <tr>
                            <td class="border border-slate-300 py-2.5 px-4 font-bold">Paslon {{ $candidate->formattedNumber() }}</td>
                            <td class="border border-slate-300 py-2.5 px-4">{{ $candidate->ketua_name }} & {{ $candidate->wakil_name }}</td>
                            <td class="border border-slate-300 py-2.5 px-4 text-right font-bold">{{ $candidate->votes_count }}</td>
                            <td class="border border-slate-300 py-2.5 px-4 text-right">{{ $pct }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border border-slate-300 py-4 px-4 text-center text-slate-500">Belum ada kandidat.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-extrabold">
                        <td colspan="2" class="border border-slate-300 py-2.5 px-4">Total Suara Sah Masuk</td>
                        <td class="border border-slate-300 py-2.5 px-4 text-right">{{ $totalVotes }}</td>
                        <td class="border border-slate-300 py-2.5 px-4 text-right">{{ $totalVotes > 0 ? '100%' : '0%' }}</td>
                    </tr>
                </tfoot>
                </table>
            </div>
        </section>

        <!-- Tanda Tangan -->
        <footer class="pt-8 grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8 text-sm">
            <div>
                <p class="text-xs text-slate-500">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <div class="text-center">
                <p class="font-semibold">Ketua Panitia KPUM BEM</p>
                <div class="h-20"></div>
                <p class="font-bold border-t border-slate-400 inline-block px-6 pt-1">( ________________ )</p>
            </div>
        </footer>
    </div>
@endsection
