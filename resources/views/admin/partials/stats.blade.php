<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Paslon Aktif</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $candidates->count() }} Paslon</p>
        <p class="text-xs text-slate-500 mt-1">Tampil di Dashboard & Voting</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Suara Masuk</p>
        <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $totalVotes }} Suara</p>
        <p class="text-xs text-slate-500 mt-1">Dari {{ $votedCount }} pemilih sudah memilih</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pemilih (DPT)</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalVoters }} Mahasiswa</p>
        <p class="text-xs text-slate-500 mt-1">{{ $notVotedCount }} belum menggunakan hak suara</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Partisipasi Pemilih</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $participationRate }}%</p>
        <div class="w-full bg-slate-100 rounded-full h-2 mt-2 overflow-hidden">
            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-300"
                 style="width: {{ min(100, $participationRate) }}%"></div>
        </div>
    </div>
</div>
