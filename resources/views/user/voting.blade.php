@extends('layouts.app')

@section('title', 'Bilik Voting Resmi — ' . $electionSetting->title)
@section('bodyClass', 'min-h-screen flex flex-col antialiased text-slate-800 relative selection:bg-indigo-600 selection:text-white')

@push('head')
<style>
    .voting-bg {
        background-image: url('{{ asset('images/campus-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    @media (max-width: 768px) {
        .voting-bg {
            background-attachment: scroll;
        }
    }
</style>
@endpush

@section('content')
    <!-- Background Kampus + Overlay -->
    <div class="voting-bg fixed inset-0 -z-20" aria-hidden="true"></div>
    <div class="fixed inset-0 -z-10 bg-gradient-to-b from-slate-950/80 via-indigo-950/65 to-slate-950/85 backdrop-blur-[2px]" aria-hidden="true"></div>

    <!-- Top Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo2.png') }}"
                     alt="Logo {{ $electionSetting->institutionName() }}"
                     class="h-7 sm:h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block border-l border-slate-200 pl-3 truncate">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-700 truncate">Bilik Voting Resmi</p>
                    <p class="text-xs font-medium text-slate-600 truncate">
                        {{ auth()->user()->isAdmin() ? 'Mode Pratinjau Admin' : auth()->user()->name . ' (' . auth()->user()->nim . ')' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-3 py-2 rounded-lg transition-colors">
                        <span>← Panel Admin</span>
                    </a>
                @endif

                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 px-3.5 py-2 rounded-lg bg-white border border-slate-300 transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                    </svg>
                    <span>Kembali<span class="hidden sm:inline"> ke Dashboard</span></span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Voting Area -->
    <main class="flex-grow max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-9 sm:py-11">
        <!-- Stepper Tahapan PEMIRA -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="bg-white/12 backdrop-blur-md border border-white/20 rounded-2xl p-2 grid grid-cols-3 gap-2 text-center text-[11px] sm:text-xs text-white shadow-lg">
                <div class="text-emerald-200 font-semibold py-2 px-2 rounded-xl">
                    ✓ 1. Kenali Kandidat
                </div>
                <div class="bg-white text-slate-900 font-extrabold py-2 px-2 rounded-xl shadow-xs">
                    2. Bilik Voting
                </div>
                <div class="text-slate-200 font-semibold py-2 px-2 rounded-xl">
                    3. Selesai & Terkunci
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto text-center mb-8">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-amber-400/20 text-amber-200 border border-amber-300/40 backdrop-blur-md mb-3">
                {{ $electionSetting->periodLabel() }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight drop-shadow-md">
                {{ ($votingType ?? 'bem') === 'mpm' ? 'Surat Suara Ketua MPM' : 'Surat Suara Elektronik BEM' }}
            </h1>
            <p class="text-slate-100/90 mt-2 text-sm leading-relaxed">
                Pilih satu pasangan calon di bawah ini, centang pernyataan persetujuan, lalu klik <strong>Kirim Suara Sekarang</strong>.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="max-w-3xl mx-auto mb-6 p-4 rounded-2xl bg-indigo-50/95 border border-indigo-200 text-xs sm:text-sm text-indigo-900 font-medium shadow-lg">
                Anda membuka halaman ini dengan akun <strong>Admin KPUM</strong> (mode pratinjau). Pengiriman suara dinonaktifkan untuk akun admin.
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-3xl mx-auto mb-6 p-4 rounded-2xl bg-rose-50/95 border border-rose-200 text-sm text-rose-700 font-medium shadow-lg">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $preselectedId = old('candidate_id', optional($selectedCandidate)->id);
        @endphp

        <form id="finalVoteForm" action="{{ route('vote.store') }}" method="POST" class="max-w-3xl mx-auto space-y-6">
            @csrf

            <!-- Pilihan Kandidat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($candidates as $candidate)
                    @php
                        $nomorFormatted = $candidate->formattedNumber();
                        $fotoUrl = $candidate->photoUrl(400);
                        $isChecked = (string) $preselectedId === (string) $candidate->id;
                    @endphp

                    <label class="candidate-option relative flex items-center gap-4 p-4 rounded-2xl bg-white/95 backdrop-blur-md border-2 transition cursor-pointer shadow-lg {{ $isChecked ? 'border-amber-400 ring-4 ring-amber-400/30' : 'border-white/70 hover:border-indigo-300' }}"
                           data-nomor="{{ (($votingType ?? 'bem') === 'mpm' ? 'CALON ' : 'PASLON ') . $nomorFormatted }}"
                           data-names="{{ $candidate->displayNames() }}"
                           data-photo="{{ $fotoUrl }}">
                        <input type="radio"
                               name="candidate_id"
                               value="{{ $candidate->id }}"
                               {{ $isChecked ? 'checked' : '' }}
                               onchange="highlightSelectedCard()"
                               class="peer sr-only"
                               required>

                        <img src="{{ $fotoUrl }}"
                             alt="Paslon {{ $nomorFormatted }}"
                             class="w-16 h-16 rounded-xl object-cover object-top border border-slate-200 shrink-0 bg-slate-100">

                        <div class="min-w-0 flex-grow">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-slate-900 text-amber-300 mb-1">
                                {{ ($votingType ?? 'bem') === 'mpm' ? 'CALON' : 'PASLON' }} {{ $nomorFormatted }}
                            </span>
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $candidate->ketua_name }}</p>
                            @if (filled($candidate->wakil_name))
                                <p class="text-xs font-semibold text-slate-500 truncate">& {{ $candidate->wakil_name }}</p>
                            @endif
                        </div>

                        <div class="w-6 h-6 rounded-full border-2 border-slate-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </label>
                @endforeach
            </div>

            <!-- Kotak Konfirmasi & Tombol Kirim Suara -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-lg space-y-5">
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs sm:text-sm text-amber-950 leading-relaxed">
                    <strong>Peringatan Hak Pilih:</strong> Hak suara hanya berlaku <strong>1 kali</strong>. Setelah suara dikirim, status akun Anda akan langsung dikunci secara permanen.
                </div>

                <label class="flex items-start gap-3 cursor-pointer select-none">
                    <input id="agreementCheckbox"
                           type="checkbox"
                           name="agreement"
                           value="1"
                           {{ old('agreement') ? 'checked' : '' }}
                           required
                           class="mt-1 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Saya menyatakan bahwa pilihan ini saya berikan secara sadar, bebas, dan rahasia, serta memahami bahwa akun saya akan terkunci setelah suara dikirim.
                    </span>
                </label>

                <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition-colors">
                        Cek Kembali Kandidat
                    </a>
                    @if (auth()->user()->isAdmin())
                        <button type="button" disabled
                                class="w-full sm:w-auto px-6 py-2.5 rounded-lg text-sm font-semibold text-slate-500 bg-slate-200 cursor-not-allowed">
                            Kirim Suara (Pratinjau Admin)
                        </button>
                    @else
                        <button id="openConfirmVoteBtn" type="button" onclick="openVoteConfirmModal()"
                                class="w-full sm:w-auto px-6 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 transition-colors cursor-pointer inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Kirim Suara Sekarang</span>
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </main>

    <!-- Modal Konfirmasi Pengiriman Suara -->
    <div id="voteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="text-base font-extrabold">Konfirmasi Pengiriman Suara</h3>
                <button type="button" onclick="closeVoteConfirmModal()" class="text-slate-300 hover:text-white p-1 rounded-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-100">
                    <img id="confirmPaslonPhoto" src="" alt="Foto Paslon Terpilih"
                         class="w-16 h-16 rounded-xl object-cover object-top border border-indigo-200 shrink-0 bg-white">
                    <div class="min-w-0">
                        <span id="confirmPaslonNumber" class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-slate-900 text-amber-300 mb-1">
                            PASLON 01
                        </span>
                        <p id="confirmPaslonNames" class="text-sm font-extrabold text-slate-900 leading-snug"></p>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Apakah Anda yakin mengirimkan hak suara untuk pasangan calon di atas? Pilihan bersifat <strong>final</strong> dan akun Anda akan langsung terkunci.
                </p>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeVoteConfirmModal()"
                            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                        Periksa Lagi
                    </button>
                    <button id="finalSubmitBtn" type="button" onclick="submitFinalVote()"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition cursor-pointer">
                        <span id="finalSubmitText">Ya, Kirim Suara</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white/92 backdrop-blur-md border-t border-white/40 py-5 px-4 mt-8">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-600">
            <p class="font-semibold">{{ $electionSetting->organizerName() }} • Sistem E-Voting Resmi</p>
            <p>Bilik Suara Elektronik Terenkripsi Sesi</p>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    function highlightSelectedCard() {
        document.querySelectorAll('.candidate-option').forEach((card) => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                card.classList.add('border-amber-400', 'ring-4', 'ring-amber-400/30');
                card.classList.remove('border-white/70');
            } else {
                card.classList.remove('border-amber-400', 'ring-4', 'ring-amber-400/30');
                card.classList.add('border-white/70');
            }
        });
    }

    function openVoteConfirmModal() {
        const form = document.getElementById('finalVoteForm');
        const selected = document.querySelector('input[name="candidate_id"]:checked');
        const agreement = document.getElementById('agreementCheckbox');

        if (!selected || !agreement || !agreement.checked) {
            form.reportValidity();
            return;
        }

        const card = selected.closest('.candidate-option');
        document.getElementById('confirmPaslonNumber').textContent = card?.dataset.nomor || '';
        document.getElementById('confirmPaslonNames').textContent = card?.dataset.names || '';
        document.getElementById('confirmPaslonPhoto').src = card?.dataset.photo || '';

        const modal = document.getElementById('voteConfirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVoteConfirmModal() {
        const modal = document.getElementById('voteConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function submitFinalVote() {
        const btn = document.getElementById('finalSubmitBtn');
        const text = document.getElementById('finalSubmitText');
        if (btn && text) {
            btn.disabled = true;
            text.textContent = 'Mengirim...';
        }
        document.getElementById('finalVoteForm').submit();
    }

    document.getElementById('voteConfirmModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeVoteConfirmModal();
    });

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
