<section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">
                Grafik & Statistik Perolehan Suara ({{ strtoupper($chartType) }})
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Visualisasi real-time hasil pemilihan {{ $chartType === 'mpm' ? 'Ketua MPM' : 'Ketua & Wakil Ketua BEM' }} ({{ $electionSetting->periodLabel() }}).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Pilihan Grafik BEM / MPM -->
            <div class="inline-flex rounded-lg border border-slate-300 bg-slate-100 p-0.5">
                <a href="{{ route('admin.dashboard', ['tab' => 'ringkasan', 'chart_type' => 'bem']) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-bold transition-colors {{ $chartType === 'bem' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                    Grafik BEM ({{ $totalVotesBem }})
                </a>
                <a href="{{ route('admin.dashboard', ['tab' => 'ringkasan', 'chart_type' => 'mpm']) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-bold transition-colors {{ $chartType === 'mpm' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                    Grafik MPM ({{ $totalVotesMpm }})
                </a>
            </div>

            <a href="{{ route('admin.export.results') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition-colors">
                Export Rekap Suara (Excel)
            </a>
            <a href="{{ route('admin.report') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 transition-colors">
                Cetak Berita Acara
            </a>
        </div>
    </div>

    @php
        $chartCandidates = $chartType === 'mpm' ? $mpmCandidates : $bemCandidates;
        $leadingCandidate = $chartCandidates->sortByDesc('votes_count')->first();
        $leadingPct = ($leadingCandidate && $totalVotes > 0)
            ? round(($leadingCandidate->votes_count / $totalVotes) * 100, 1)
            : 0;
    @endphp

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Suara Sah</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $totalVotes }}</p>
            <p class="text-xs text-slate-500 mt-0.5">Dari {{ $totalVoters }} total DPT</p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Partisipasi Pemilih</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $participationRate }}%</p>
            <p class="text-xs text-slate-500 mt-0.5">{{ $votedCount }} sudah • {{ $notVotedCount }} belum</p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                {{ $chartType === 'mpm' ? 'Calon Unggul Sementara' : 'Paslon Unggul Sementara' }}
            </p>
            @if ($leadingCandidate && $totalVotes > 0)
                <p class="text-base font-extrabold text-slate-900 mt-1 truncate">
                    {{ $chartType === 'mpm' ? 'Calon' : 'Paslon' }} {{ $leadingCandidate->formattedNumber() }} ({{ $leadingPct }}%)
                </p>
                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $leadingCandidate->displayNames() }}</p>
            @else
                <p class="text-base font-bold text-slate-400 mt-1">Belum ada suara</p>
                <p class="text-xs text-slate-400 mt-0.5">Menunggu pemilih</p>
            @endif
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Bilik Suara</p>
            <p class="text-base font-extrabold mt-1 {{ $votingStatus['open'] ? 'text-emerald-700' : 'text-amber-700' }}">
                {{ $votingStatus['label'] }}
            </p>
            <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $votingStatus['reason'] }}</p>
        </div>
    </div>

    @if ($chartCandidates->isEmpty())
        <div class="text-center py-8 text-sm text-slate-500">
            Belum ada kandidat {{ strtoupper($chartType) }} terdaftar. Tambahkan kandidat pada tab <strong>Kelola Kandidat</strong>.
        </div>
    @else
        <!-- Grafik Perolehan Suara -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 p-5 rounded-2xl border border-slate-200 bg-slate-50/40 flex flex-col">
                <h3 class="text-sm font-extrabold text-slate-800 mb-1">Grafik Batang Perolehan Suara</h3>
                <p class="text-xs text-slate-500 mb-4">Jumlah suara sah yang diperoleh masing-masing pasangan calon.</p>
                <div class="relative flex-grow min-h-[220px] sm:min-h-[260px]">
                    <canvas id="resultsBarChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-5 p-5 rounded-2xl border border-slate-200 bg-slate-50/40 flex flex-col">
                <h3 class="text-sm font-extrabold text-slate-800 mb-1">Proporsi Suara (%)</h3>
                <p class="text-xs text-slate-500 mb-4">Distribusi persentase suara masuk antar paslon.</p>
                <div class="relative flex-grow min-h-[220px] sm:min-h-[260px] flex items-center justify-center">
                    <canvas id="resultsDoughnutChart"></canvas>
                </div>
            </div>
        </div>
    @endif
</section>
