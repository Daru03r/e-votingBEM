<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Pengaturan Identitas & Jadwal Pemilihan -->
    <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Pengaturan & Jadwal Pemilihan</h2>
            <p class="text-xs text-slate-500 mt-1">
                Sesuaikan nama pemilihan, identitas kampus, periode kepengurusan, serta jadwal buka/tutup bilik suara.
            </p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="electionTitle" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Judul / Nama Pemilihan
                </label>
                <input id="electionTitle" type="text" name="title" value="{{ old('title', $electionSetting->title) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="institutionName" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Institusi / Kampus
                    </label>
                    <input id="institutionName" type="text" name="institution_name"
                           value="{{ old('institution_name', $electionSetting->institutionName()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="organizerName" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Penyelenggara (KPUM)
                    </label>
                    <input id="organizerName" type="text" name="organizer_name"
                           value="{{ old('organizer_name', $electionSetting->organizerName()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label for="electionPeriod" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Periode Kepengurusan
                </label>
                <input id="electionPeriod" type="text" name="period"
                       value="{{ old('period', $electionSetting->periodLabel()) }}"
                       placeholder="Contoh: Periode 2026/2027"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="mpmToken" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Token Khusus Pemilihan Ketua MPM (Opsional)
                </label>
                <input id="mpmToken" type="text" name="mpm_token"
                       value="{{ old('mpm_token', $electionSetting->mpm_token) }}"
                       placeholder="Contoh: MPM-2026-KHUSUS (kosongkan jika tidak digunakan)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-[11px] text-slate-500 mt-1">
                    Bagikan token ini hanya kepada angkatan/mahasiswa yang berhak memilih Ketua MPM.
                </p>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold text-slate-900">Status Bilik Suara</p>
                    <p class="text-xs text-slate-500">Matikan toggle ini jika ingin menutup sementara proses pemungutan suara.</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="is_voting_open" value="1"
                           {{ old('is_voting_open', $electionSetting->is_voting_open) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    <span class="text-xs font-bold text-slate-700">Buka Voting</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="votingStartAt" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Waktu Mulai (Opsional)
                    </label>
                    <input id="votingStartAt" type="datetime-local" name="voting_start_at"
                           value="{{ old('voting_start_at', $electionSetting->voting_start_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="votingEndAt" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Waktu Selesai (Opsional)
                    </label>
                    <input id="votingEndAt" type="datetime-local" name="voting_end_at"
                           value="{{ old('voting_end_at', $electionSetting->voting_end_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between gap-4 border-t border-slate-100">
                <span class="text-xs font-semibold {{ $votingStatus['open'] ? 'text-emerald-700' : 'text-amber-700' }}">
                    Status Saat Ini: {{ $votingStatus['label'] }}
                </span>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-slate-900 hover:bg-slate-800 transition-colors cursor-pointer">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </section>

    <!-- Persiapan Periode Baru (Reset Seluruh Suara) -->
    <section class="lg:col-span-5 bg-white rounded-2xl border border-rose-200 shadow-xs p-6 space-y-4">
        <div>
            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                Persiapan Periode Baru
            </span>
            <h3 class="text-base font-extrabold text-slate-900 mt-2">Reset Seluruh Suara Pemilihan</h3>
            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                Gunakan fitur ini hanya setelah pemilihan selesai dan Berita Acara sudah dicetak untuk memulai periode PEMIRA berikutnya. Seluruh suara akan dihapus dan hak pilih DPT dibuka kembali.
            </p>
        </div>

        <form action="{{ route('admin.settings.reset-votes') }}" method="POST" class="space-y-4"
              onsubmit="return confirm('PERHATIAN: Semua suara masuk akan dihapus permanen. Lanjutkan?');">
            @csrf

            <div>
                <label for="resetAdminPassword" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Konfirmasi Password Admin
                </label>
                <input id="resetAdminPassword" type="password" name="admin_password" required
                       placeholder="Masukkan password admin Anda"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rose-500">
            </div>

            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="confirm_reset" value="1" required
                       class="mt-0.5 w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500 cursor-pointer">
                <span class="text-xs text-slate-700 leading-relaxed">
                    Saya memahami seluruh data suara saat ini akan dihapus untuk memulai periode baru.
                </span>
            </label>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors cursor-pointer">
                Reset Semua Suara Pemilihan
            </button>
        </form>
    </section>
</div>
