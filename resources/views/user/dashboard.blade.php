@extends('layouts.app')

@section('title', 'Dashboard Kandidat — ' . $electionSetting->title)
@section('bodyClass', 'min-h-screen flex flex-col antialiased text-slate-800 relative selection:bg-indigo-600 selection:text-white')

@push('head')
<style>
    .dashboard-bg {
        background-image: url('{{ asset('images/campus-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    @media (max-width: 768px) {
        .dashboard-bg {
            background-attachment: scroll;
        }
    }

    @media (max-width: 640px) {
        .candidate-card.is-active .candidate-photo-frame {
            margin: -10px 8px 0 8px;
        }
    }

    .candidate-card {
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.3s ease;
    }

    .candidate-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 20px 35px -12px rgba(15, 23, 42, 0.32);
    }

    .candidate-card.is-active {
        transform: translateY(-4px);
        border-color: #94a3b8;
        box-shadow: 0 24px 42px -12px rgba(15, 23, 42, 0.38);
    }

    /* Gaya Foto Default & Saat Diklik (Keluar / Pop-out) */
    .candidate-photo-frame {
        position: relative;
        z-index: 20;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                    border-radius 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                    margin 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .candidate-photo-img {
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    filter 0.45s ease;
    }

    .candidate-card:hover .candidate-photo-img {
        transform: scale(1.06);
    }

    .candidate-card.is-active .candidate-photo-frame {
        margin: -14px 14px 0 14px;
        border-radius: 0.875rem;
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 18px 30px -10px rgba(15, 23, 42, 0.38), 0 0 0 1px rgba(226, 232, 240, 0.9);
    }

    .candidate-card.is-active .candidate-photo-img {
        transform: scale(1.08);
        filter: contrast(1.05) saturate(1.08);
    }

    /* Panel Visi, Misi & Tombol Voting muncul meluncur dari bawah foto */
    .candidate-reveal-wrapper {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.48s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .candidate-card.is-active .candidate-reveal-wrapper {
        grid-template-rows: 1fr;
    }

    .candidate-reveal-inner {
        overflow: hidden;
    }

    .candidate-reveal-content {
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.38s ease 0.08s,
                    transform 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.05s;
    }

    .candidate-card.is-active .candidate-reveal-content {
        opacity: 1;
        transform: translateY(0);
    }

    .candidate-chevron {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .candidate-card.is-active .candidate-chevron {
        transform: rotate(180deg);
    }
</style>
@endpush

@section('content')
    <!-- Background Kampus + Academic Overlay -->
    <div class="dashboard-bg fixed inset-0 -z-20" aria-hidden="true"></div>
    <div class="fixed inset-0 -z-10 bg-gradient-to-b from-slate-950/75 via-indigo-950/60 to-slate-950/85 backdrop-blur-[1.5px]" aria-hidden="true"></div>

    <!-- Top Navigation Bar Kampus -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo2.png') }}"
                     alt="Logo {{ $electionSetting->institutionName() }}"
                     class="h-7 sm:h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block border-l border-slate-200 pl-3 truncate">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-700 truncate">
                        {{ $electionSetting->organizerName() }}
                    </p>
                    <p class="text-xs font-semibold text-slate-600 truncate">
                        {{ $electionSetting->periodLabel() }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3.5 shrink-0">
                <div class="flex items-center gap-2 bg-slate-100/90 border border-slate-200/80 rounded-full px-3 py-1.5 max-w-[165px] sm:max-w-none">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <div class="text-left leading-tight min-w-0">
                        <p class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500 font-medium hidden sm:block">
                            @if (auth()->user()->isAdmin())
                                Mode Pratinjau Admin
                            @else
                                NIM {{ auth()->user()->nim }}{{ auth()->user()->kelas ? ' • ' . auth()->user()->kelas : '' }}
                            @endif
                        </p>
                    </div>
                </div>

                @if (auth()->user()->isAdmin())
                    <div class="hidden sm:inline-flex items-center rounded-lg border border-slate-200 bg-slate-100 p-0.5 text-xs font-semibold">
                        <a href="{{ route('dashboard', ['type' => 'bem']) }}"
                           class="px-2.5 py-1 rounded-md {{ ($votingType ?? 'bem') === 'bem' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                            BEM
                        </a>
                        <a href="{{ route('dashboard', ['type' => 'mpm']) }}"
                           class="px-2.5 py-1 rounded-md {{ ($votingType ?? 'bem') === 'mpm' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                            MPM
                        </a>
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-3 sm:px-3.5 py-2 rounded-lg transition-colors">
                        <span>← Panel Admin</span>
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-rose-700 bg-white hover:bg-rose-50 border border-rose-300 px-3 sm:px-3.5 py-2 rounded-lg transition-colors cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="hidden xs:inline sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-9 sm:py-12">
        <!-- Stepper Tahapan PEMIRA -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="bg-white/12 backdrop-blur-md border border-white/20 rounded-2xl p-2 grid grid-cols-3 gap-2 text-center text-[11px] sm:text-xs text-white shadow-lg">
                <div class="bg-white text-slate-900 font-extrabold py-2 px-2 rounded-xl shadow-xs">
                    1. Kenali Kandidat
                </div>
                <div class="text-slate-200 font-semibold py-2 px-2 rounded-xl">
                    2. Bilik Voting
                </div>
                <div class="text-slate-200 font-semibold py-2 px-2 rounded-xl">
                    3. Selesai & Terkunci
                </div>
            </div>
        </div>

        <!-- Hero -->
        <div class="max-w-3xl mx-auto text-center mb-11">
            <div class="inline-flex flex-wrap items-center justify-center gap-2 mb-4">
                <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-amber-400/20 text-amber-200 border border-amber-300/40 backdrop-blur-md">
                    {{ $electionSetting->periodLabel() }}
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold bg-white/15 text-white border border-white/25">
                    <span class="w-2 h-2 rounded-full {{ $votingStatus['open'] ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                    {{ $votingStatus['label'] }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-tight drop-shadow-md">
                {{ ($votingType ?? 'bem') === 'mpm' ? 'Pemilihan Ketua MPM' : $electionSetting->title }}
            </h1>
            <p class="text-slate-100/90 mt-3.5 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed drop-shadow-sm">
                Klik salah satu kartu pasangan calon di bawah ini untuk memunculkan visi, misi, dan tombol voting langsung dari bawah foto kandidat.
            </p>

            @if (! $votingStatus['open'])
                <div class="mt-6 inline-flex flex-col items-center gap-1.5 px-5 py-3 rounded-2xl bg-amber-50/95 border border-amber-200 text-xs sm:text-sm font-medium text-amber-900 shadow-lg">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                        <span><strong>{{ $votingStatus['label'] }}:</strong> {{ $votingStatus['reason'] }}</span>
                    </div>
                    @if ($votingStatus['code'] === 'upcoming' && $electionSetting->voting_start_at)
                        <span id="dashboardCountdown"
                              data-target-ts="{{ $electionSetting->voting_start_at->timestamp * 1000 }}"
                              class="text-xs font-extrabold text-indigo-700">
                            Halaman akan otomatis refresh saat voting dibuka...
                        </span>
                    @endif
                </div>
            @elseif ($candidates->isNotEmpty())
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('voting.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-white hover:bg-slate-100 text-slate-900 font-semibold text-sm border border-white shadow-sm transition-colors">
                        <span>Langsung ke Bilik Voting</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="max-w-3xl mx-auto mb-8 p-4 rounded-xl bg-emerald-50/95 border border-emerald-200 text-sm text-emerald-800 font-medium shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-3xl mx-auto mb-8 p-4 rounded-xl bg-rose-50/95 border border-rose-200 text-sm text-rose-700 font-medium shadow-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Grid Kandidat -->
        @if ($candidates->isEmpty())
            <div class="max-w-lg mx-auto bg-white/95 backdrop-blur-md rounded-2xl border border-white/60 p-10 text-center shadow-xl">
                <p class="text-base font-bold text-slate-800">Belum Ada Data Kandidat</p>
                <p class="text-sm text-slate-500 mt-1">Data pasangan calon belum tersedia. Silakan hubungi panitia KPUM.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 items-start">
                @foreach ($candidates as $candidate)
                    @php
                        $nomorFormatted = $candidate->formattedNumber();
                        $misiLines = $candidate->misiLines();
                        $fotoUrl = $candidate->photoUrl(600);
                    @endphp

                    <article
                        class="candidate-card bg-white rounded-2xl border border-slate-200 shadow-lg overflow-visible cursor-pointer select-none"
                        data-candidate-card
                        role="button"
                        tabindex="0"
                        aria-expanded="false"
                        onclick="toggleCandidateCard(this)"
                        onkeydown="handleCardKeydown(event, this)">

                        <!-- Foto Paslon (Berubah Gaya Saat Diklik) -->
                        <div class="candidate-photo-frame relative aspect-[4/3] w-auto bg-slate-100 overflow-hidden rounded-t-2xl border-b border-slate-100">
                            <img src="{{ $fotoUrl }}"
                                 alt="Foto Paslon {{ $candidate->nomor_urut }} - {{ $candidate->ketua_name }} & {{ $candidate->wakil_name }}"
                                 class="candidate-photo-img w-full h-full object-cover object-top">
                            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/75 via-slate-950/25 to-transparent pointer-events-none"></div>
                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-lg text-xs font-extrabold bg-slate-900/90 text-white tracking-wide shadow-sm">
                                {{ ($votingType ?? 'bem') === 'mpm' ? 'CALON' : 'PASLON' }} {{ $nomorFormatted }}
                            </span>
                            <span class="absolute bottom-3 left-3.5 text-xs font-semibold text-white/95">
                                {{ ($votingType ?? 'bem') === 'mpm' ? 'Calon Ketua MPM' : 'Calon Ketua & Wakil BEM' }}
                            </span>
                        </div>

                        <!-- Nama Pasangan Calon & Indikator Klik -->
                        <div class="px-6 pt-5 pb-5 text-center">
                            <div class="mb-2">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-indigo-600">
                                    {{ ($votingType ?? 'bem') === 'mpm' ? 'Calon Ketua MPM' : 'Calon Ketua BEM' }}
                                </span>
                                <h2 class="text-lg font-extrabold text-slate-900 leading-snug">{{ $candidate->ketua_name }}</h2>
                            </div>
                            @if (($votingType ?? 'bem') === 'bem' && filled($candidate->wakil_name))
                                <div class="mb-4">
                                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Wakil Ketua BEM</span>
                                    <h3 class="text-base font-bold text-slate-700 leading-snug">{{ $candidate->wakil_name }}</h3>
                                </div>
                            @else
                                <div class="mb-4"></div>
                            @endif

                            <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                <span data-toggle-label>Klik untuk Lihat Visi, Misi & Vote</span>
                                <svg class="candidate-chevron w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- Visi, Misi & Tombol Voting (Muncul dari Bawah Foto Saat Diklik) -->
                        <div class="candidate-reveal-wrapper">
                            <div class="candidate-reveal-inner">
                                <div class="candidate-reveal-content px-6 pb-6 pt-3 space-y-4 border-t border-slate-100">
                                    <div>
                                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-1.5 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                            Visi
                                        </h4>
                                        <p class="text-sm text-slate-600 leading-relaxed bg-slate-50/90 p-3.5 rounded-xl border border-slate-100">
                                            {{ $candidate->visi ?: 'Visi belum dicantumkan.' }}
                                        </p>
                                    </div>

                                    <div>
                                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-2 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Misi
                                        </h4>
                                        @if ($misiLines->isNotEmpty())
                                            <ol class="space-y-2 text-sm text-slate-600">
                                                @foreach ($misiLines as $index => $poinMisi)
                                                    <li class="flex items-start gap-2.5 leading-relaxed">
                                                        <span class="mt-0.5 w-5 h-5 rounded-md bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                            {{ $index + 1 }}
                                                        </span>
                                                        <span>{{ $poinMisi }}</span>
                                                    </li>
                                                @endforeach
                                            </ol>
                                        @else
                                            <p class="text-sm text-slate-500 italic">Misi belum dicantumkan.</p>
                                        @endif
                                    </div>

                                    <div class="pt-3 border-t border-slate-100" onclick="event.stopPropagation()">
                                        @if ($votingStatus['open'])
                                            <a href="{{ route('voting.index', ['paslon' => $candidate->id, 'type' => auth()->user()->isAdmin() ? ($votingType ?? 'bem') : null]) }}"
                                               class="w-full py-3 px-4 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                                                <span>Vote {{ ($votingType ?? 'bem') === 'mpm' ? 'Calon' : 'Paslon' }} {{ $nomorFormatted }}</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                </svg>
                                            </a>
                                        @else
                                            <button type="button" disabled
                                                    class="w-full py-3 px-4 rounded-lg bg-slate-200 text-slate-500 font-semibold text-sm cursor-not-allowed">
                                                {{ $votingStatus['label'] }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="bg-white/92 backdrop-blur-md border-t border-white/40 py-5 px-4 mt-10">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-600">
            <p class="font-semibold">{{ $electionSetting->organizerName() }} • Sistem E-Voting Resmi</p>
            <p>Junjung tinggi asas Langsung, Umum, Bebas, Rahasia, Jujur, dan Adil.</p>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    function toggleCandidateCard(card) {
        const isActive = card.classList.toggle('is-active');
        card.setAttribute('aria-expanded', isActive ? 'true' : 'false');

        const label = card.querySelector('[data-toggle-label]');
        if (label) {
            label.textContent = isActive
                ? 'Tutup Visi & Misi'
                : 'Klik untuk Lihat Visi, Misi & Vote';
        }

        if (isActive && window.innerWidth < 768) {
            setTimeout(() => {
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 120);
        }
    }

    function handleCardKeydown(event, card) {
        if (event.key === 'Enter' || event.key === ' ') {
            if (event.target.closest('a, button')) {
                return;
            }
            event.preventDefault();
            toggleCandidateCard(card);
        }
    }

    (function initScheduledRefresh() {
        const el = document.getElementById('dashboardCountdown');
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
