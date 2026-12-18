@extends('layouts.app')

@section('title', 'Panel Admin — ' . $electionSetting->title)

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@php
    $activeTab = request()->query('tab');
    if (! $activeTab && (request()->filled('q') || request()->filled('status') || request()->filled('jurusan') || request()->filled('kelas') || request()->has('page'))) {
        $activeTab = 'dpt';
    }
    $activeTab = in_array($activeTab, ['ringkasan', 'kandidat', 'dpt', 'pengaturan', 'audit'], true)
        ? $activeTab
        : 'ringkasan';
@endphp

@section('content')
    <!-- Topbar Admin -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo2.png') }}"
                     alt="Logo Kampus"
                     class="h-7 sm:h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block border-l border-slate-200 pl-3 truncate">
                    <p class="text-sm font-bold text-slate-900 truncate">Panel Admin KPUM</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $electionSetting->title }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $votingStatus['open'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $votingStatus['open'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $votingStatus['label'] }}
                </span>

                <a href="{{ route('dashboard') }}" target="_blank"
                   class="px-2.5 sm:px-3 py-1.5 rounded-lg text-[11px] sm:text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                    Pratinjau<span class="hidden sm:inline"> Pemilih</span>
                </a>
                <a href="{{ route('password.edit') }}"
                   class="px-2.5 sm:px-3 py-1.5 rounded-lg text-[11px] sm:text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                    Password
                </a>

                <div class="h-5 w-px bg-slate-200"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-rose-600 px-3 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Notifikasi Sukses / Error -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm font-medium text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        @include('admin.partials.stats')

        <!-- Navigasi Tab -->
        <nav class="bg-white rounded-2xl border border-slate-200 p-1.5 flex flex-nowrap md:flex-wrap overflow-x-auto gap-1 shadow-xs" aria-label="Navigasi Panel Admin">
            @php
                $tabs = [
                    'ringkasan' => 'Rekap & Hasil Suara',
                    'kandidat' => 'Kelola Kandidat (' . $candidates->count() . ')',
                    'dpt' => 'Data Pemilih / DPT (' . $totalVoters . ')',
                    'pengaturan' => 'Jadwal & Pengaturan',
                    'audit' => 'Audit Log',
                ];
            @endphp

            @foreach ($tabs as $key => $label)
                <button type="button"
                        data-tab-target="{{ $key }}"
                        onclick="switchAdminTab('{{ $key }}')"
                        class="admin-tab-btn shrink-0 whitespace-nowrap px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === $key ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </button>
            @endforeach
        </nav>

        <!-- Panel Tab -->
        <div id="tab-ringkasan" class="admin-tab-panel {{ $activeTab === 'ringkasan' ? '' : 'hidden' }}">
            @include('admin.partials.results')
        </div>

        <div id="tab-kandidat" class="admin-tab-panel {{ $activeTab === 'kandidat' ? '' : 'hidden' }}">
            @include('admin.partials.candidates')
        </div>

        <div id="tab-dpt" class="admin-tab-panel {{ $activeTab === 'dpt' ? '' : 'hidden' }}">
            @include('admin.partials.voters')
        </div>

        <div id="tab-pengaturan" class="admin-tab-panel {{ $activeTab === 'pengaturan' ? '' : 'hidden' }}">
            @include('admin.partials.settings')
        </div>

        <div id="tab-audit" class="admin-tab-panel {{ $activeTab === 'audit' ? '' : 'hidden' }}">
            @include('admin.partials.audit-logs')
        </div>
    </main>

    <!-- Modal Edit / Ganti Kandidat -->
    <div id="editCandidateModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between shrink-0">
                <h3 class="text-base font-bold">Ganti / Edit Data Kandidat</h3>
                <button type="button" onclick="closeEditCandidateModal()" class="text-slate-300 hover:text-white p-1 rounded-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="editCandidateForm" method="POST" enctype="multipart/form-data" class="p-6 overflow-y-auto space-y-4">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-4">
                    <img id="editPhotoPreview" src="" alt="Preview Foto"
                         class="w-20 h-20 rounded-xl object-cover object-top border border-slate-200 shrink-0 bg-slate-100">
                    <div class="flex-grow">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Ganti Foto Kandidat (Opsional)
                        </label>
                        <input id="editPhotoInput" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                               onchange="previewSelectedPhoto(this, 'editPhotoPreview')"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-300 rounded-xl p-1 cursor-pointer">
                        <label id="removePhotoWrapper" class="mt-2 inline-flex items-center gap-2 text-xs text-rose-600 font-medium cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                            <span>Hapus foto saat ini (kembali ke avatar bawaan)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Urut Paslon
                    </label>
                    <input id="editNomorUrut" type="number" name="nomor_urut" min="1" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Calon Ketua
                        </label>
                        <input id="editKetuaName" type="text" name="ketua_name" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Calon Wakil
                        </label>
                        <input id="editWakilName" type="text" name="wakil_name" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Visi
                    </label>
                    <textarea id="editVisi" name="visi" rows="2" required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Misi (1 baris = 1 poin misi)
                    </label>
                    <textarea id="editMisi" name="misi" rows="4" required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditCandidateModal()"
                            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Data Pemilih & Reset Password -->
    <div id="editVoterModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="text-base font-bold">Edit Pemilih & Reset Password</h3>
                <button type="button" onclick="closeEditVoterModal()" class="text-slate-300 hover:text-white p-1 rounded-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-6">
                <form id="editVoterForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">NIM</label>
                        <input id="editVoterNim" type="text" name="nim" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Mahasiswa</label>
                        <input id="editVoterName" type="text" name="name" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kelas</label>
                            <input id="editVoterKelas" type="text" name="kelas" list="kelasPresetOptions" required
                                   placeholder="Contoh: Reguler B / TI-1A"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Jurusan</label>
                            <select id="editVoterJurusan" name="jurusan" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition cursor-pointer">
                            Simpan Data Pemilih
                        </button>
                    </div>
                </form>

                <hr class="border-slate-200">

                <form id="resetVoterPasswordForm" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Reset Password Pemilih (Opsional)
                        </label>
                        <input type="text" name="new_password" minlength="6" placeholder="Kosongkan untuk reset ke NIM"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <button type="button" onclick="closeEditVoterModal()"
                                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                            Tutup
                        </button>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-amber-900 bg-amber-100 hover:bg-amber-200 transition cursor-pointer">
                            Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchAdminTab(tabKey) {
        document.querySelectorAll('.admin-tab-panel').forEach((panel) => {
            panel.classList.toggle('hidden', panel.id !== 'tab-' + tabKey);
        });

        document.querySelectorAll('.admin-tab-btn').forEach((btn) => {
            const isActive = btn.getAttribute('data-tab-target') === tabKey;
            btn.classList.toggle('bg-indigo-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('shadow-xs', isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('hover:bg-slate-100', !isActive);
        });

        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabKey);
        window.history.replaceState({}, '', url);

        if (window.adminCharts) {
            Object.values(window.adminCharts).forEach((chart) => {
                if (chart && typeof chart.resize === 'function') {
                    chart.resize();
                }
            });
        }
    }

    function toggleWakilField(prefix) {
        const select = document.getElementById(prefix + 'ElectionType');
        const wrapper = document.getElementById(prefix + 'WakilWrapper');
        const input = document.getElementById(prefix + 'WakilInput');
        if (!select || !wrapper || !input) return;
        const isMpm = select.value === 'mpm';
        wrapper.classList.toggle('hidden', isMpm);
        input.required = !isMpm;
        if (isMpm) input.value = '';
    }

    function previewSelectedPhoto(input, imgId) {
        const preview = document.getElementById(imgId);
        if (!preview || !input.files || !input.files[0]) {
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }

    const editCandidateModal = document.getElementById('editCandidateModal');
    const editCandidateForm = document.getElementById('editCandidateForm');
    const editPhotoPreview = document.getElementById('editPhotoPreview');
    const editPhotoInput = document.getElementById('editPhotoInput');
    const removePhotoWrapper = document.getElementById('removePhotoWrapper');
    const editNomorUrut = document.getElementById('editNomorUrut');
    const editKetuaName = document.getElementById('editKetuaName');
    const editWakilName = document.getElementById('editWakilName');
    const editVisi = document.getElementById('editVisi');
    const editMisi = document.getElementById('editMisi');

    function openEditCandidateModal(data) {
        editCandidateForm.action = data.updateUrl;
        editPhotoPreview.src = data.photoUrl;
        if (editPhotoInput) editPhotoInput.value = '';
        editNomorUrut.value = data.nomor_urut;
        editKetuaName.value = data.ketua_name;
        editWakilName.value = data.wakil_name;
        editVisi.value = data.visi || '';
        editMisi.value = data.misi || '';

        const removeCheckbox = removePhotoWrapper.querySelector('input[type="checkbox"]');
        removeCheckbox.checked = false;
        removePhotoWrapper.style.display = data.hasPhoto ? 'inline-flex' : 'none';

        editCandidateModal.classList.remove('hidden');
        editCandidateModal.classList.add('flex');
    }

    function closeEditCandidateModal() {
        editCandidateModal.classList.add('hidden');
        editCandidateModal.classList.remove('flex');
    }

    const editVoterModal = document.getElementById('editVoterModal');
    const editVoterForm = document.getElementById('editVoterForm');
    const resetVoterPasswordForm = document.getElementById('resetVoterPasswordForm');
    const editVoterNim = document.getElementById('editVoterNim');
    const editVoterName = document.getElementById('editVoterName');
    const editVoterKelas = document.getElementById('editVoterKelas');
    const editVoterJurusan = document.getElementById('editVoterJurusan');

    function openEditVoterModal(data) {
        editVoterForm.action = data.updateUrl;
        resetVoterPasswordForm.action = data.resetPasswordUrl;
        editVoterNim.value = data.nim;
        editVoterName.value = data.name;
        editVoterKelas.value = data.kelas || '';
        editVoterJurusan.value = data.jurusan || '';

        editVoterModal.classList.remove('hidden');
        editVoterModal.classList.add('flex');
    }

    function closeEditVoterModal() {
        editVoterModal.classList.add('hidden');
        editVoterModal.classList.remove('flex');
    }

    editCandidateModal.addEventListener('click', (e) => {
        if (e.target === editCandidateModal) closeEditCandidateModal();
    });

    editVoterModal.addEventListener('click', (e) => {
        if (e.target === editVoterModal) closeEditVoterModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!editCandidateModal.classList.contains('hidden')) closeEditCandidateModal();
            if (!editVoterModal.classList.contains('hidden')) closeEditVoterModal();
        }
    });

    // Inisialisasi Grafik Admin (Chart.js)
    window.adminCharts = {};
    if (typeof Chart !== 'undefined') {
        const candidateLabels = @json(($chartType === 'mpm' ? $mpmCandidates : $bemCandidates)->map(fn ($c) => 'Paslon ' . $c->formattedNumber() . ' (' . $c->ketua_name . ')')->values());
        const candidateVotes = @json(($chartType === 'mpm' ? $mpmCandidates : $bemCandidates)->pluck('votes_count')->values());
        const palette = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6'];

        const barCtx = document.getElementById('resultsBarChart');
        if (barCtx && candidateLabels.length > 0) {
            window.adminCharts.resultsBar = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: candidateLabels,
                    datasets: [{
                        label: 'Jumlah Suara',
                        data: candidateVotes,
                        backgroundColor: candidateLabels.map((_, i) => palette[i % palette.length]),
                        borderRadius: 10,
                        maxBarThickness: 56,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const doughnutCtx = document.getElementById('resultsDoughnutChart');
        if (doughnutCtx && candidateLabels.length > 0) {
            window.adminCharts.resultsDoughnut = new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: candidateLabels,
                    datasets: [{
                        data: candidateVotes,
                        backgroundColor: candidateLabels.map((_, i) => palette[i % palette.length]),
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14 } }
                    }
                }
            });
        }

        const jurusanLabels = @json($jurusanStats->pluck('jurusan')->values());
        const jurusanVoted = @json($jurusanStats->pluck('voted')->values());
        const jurusanNotVoted = @json($jurusanStats->pluck('not_voted')->values());

        const jurusanCtx = document.getElementById('jurusanChart');
        if (jurusanCtx && jurusanLabels.length > 0) {
            window.adminCharts.jurusan = new Chart(jurusanCtx, {
                type: 'bar',
                data: {
                    labels: jurusanLabels,
                    datasets: [
                        { label: 'Sudah Memilih', data: jurusanVoted, backgroundColor: '#10b981', borderRadius: 6 },
                        { label: 'Belum Memilih', data: jurusanNotVoted, backgroundColor: '#f59e0b', borderRadius: 6 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }

        const kelasLabels = @json($kelasStats->map(fn ($r) => $r['kelas'] . ' (' . ($r['jurusan'] === 'Teknik Informatika' ? 'TI' : ($r['jurusan'] === 'Sistem Informasi' ? 'SI' : '-')) . ')')->values());
        const kelasVoted = @json($kelasStats->pluck('voted')->values());
        const kelasNotVoted = @json($kelasStats->pluck('not_voted')->values());

        const kelasCtx = document.getElementById('kelasChart');
        if (kelasCtx && kelasLabels.length > 0) {
            window.adminCharts.kelas = new Chart(kelasCtx, {
                type: 'bar',
                data: {
                    labels: kelasLabels,
                    datasets: [
                        { label: 'Sudah Memilih', data: kelasVoted, backgroundColor: '#4f46e5', borderRadius: 6 },
                        { label: 'Belum Memilih', data: kelasNotVoted, backgroundColor: '#cbd5e1', borderRadius: 6 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }
    }
</script>
@endpush
