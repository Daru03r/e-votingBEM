<div class="space-y-6">
    <!-- Grafik Data Pemilih per Jurusan & per Kelas -->
    @if ($jurusanStats->isNotEmpty())
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Grafik Partisipasi per Jurusan -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col">
                <div class="mb-4">
                    <h3 class="text-base font-extrabold text-slate-900">Grafik Pemilih per Jurusan</h3>
                    <p class="text-xs text-slate-500">Perbandingan pemilih sudah & belum memilih (Teknik Informatika vs Sistem Informasi).</p>
                </div>
                <div class="relative flex-grow min-h-[220px] sm:min-h-[250px]">
                    <canvas id="jurusanChart"></canvas>
                </div>
            </div>

            <!-- Grafik Partisipasi per Kelas -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col">
                <div class="mb-4">
                    <h3 class="text-base font-extrabold text-slate-900">Grafik Pemilih per Kelas</h3>
                    <p class="text-xs text-slate-500">Distribusi hak pilih mahasiswa di setiap kelas.</p>
                </div>
                <div class="relative flex-grow min-h-[220px] sm:min-h-[250px]">
                    <canvas id="kelasChart"></canvas>
                </div>
            </div>
        </section>
    @endif

    <!-- Import DPT Massal (CSV) -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="max-w-xl">
            <div class="flex items-center gap-3">
                <h2 class="text-base font-extrabold text-slate-900">Import Daftar Pemilih Tetap (CSV)</h2>
                <a href="{{ route('admin.voters.template') }}"
                   class="text-xs font-bold text-indigo-600 hover:text-indigo-800 underline">
                    Unduh Seluruh Data Mahasiswa (Excel)
                </a>
            </div>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Mendukung format CSV SIAKAD (<code>No.;NIM;Nama;Program Studi</code> dengan pemisah <code>;</code>) maupun format <code>nim,nama,kelas,jurusan,password</code>. Yang diambil cukup <strong>NIM</strong>, <strong>Nama</strong>, dan <strong>Program Studi</strong>; password otomatis memakai NIM jika kosong.
            </p>
        </div>

        <form action="{{ route('admin.voters.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
            @csrf
            <input type="text" name="default_kelas" list="kelasPresetOptions" placeholder="Kelas (mis. Reguler B / TI-1A)"
                   class="px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-48">
            <datalist id="kelasPresetOptions">
                <option value="Reguler B">
                <option value="Reguler A">
                <option value="Karyawan">
                <option value="TI-1A">
                <option value="SI-1A">
            </datalist>
            <input type="file" name="csv_file" accept=".csv,.txt,text/csv" required
                   class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-xl p-1.5 cursor-pointer">
            <button type="submit"
                    class="py-2.5 px-5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition-colors cursor-pointer whitespace-nowrap">
                Unggah & Import DPT
            </button>
        </form>
    </section>

    <!-- Tabel DPT dengan Pencarian & Filter -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Daftar Pemilih Tetap (DPT)</h2>
                <p class="text-xs text-slate-500">Kelola data pemilih per kelas & jurusan, reset password, atau reset hak suara.</p>
            </div>

            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="dpt">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari NIM, nama, kelas..."
                       class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <select name="jurusan"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="all" {{ $jurusanFilter === 'all' ? 'selected' : '' }}>Semua Jurusan</option>
                    <option value="Teknik Informatika" {{ $jurusanFilter === 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                    <option value="Sistem Informasi" {{ $jurusanFilter === 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                </select>
                <select name="kelas"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="all" {{ $kelasFilter === 'all' ? 'selected' : '' }}>Semua Kelas</option>
                    @foreach ($kelasList as $kelasItem)
                        <option value="{{ $kelasItem }}" {{ $kelasFilter === $kelasItem ? 'selected' : '' }}>{{ $kelasItem }}</option>
                    @endforeach
                </select>
                <select name="status"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="not_voted" {{ $statusFilter === 'not_voted' ? 'selected' : '' }}>Belum Memilih</option>
                    <option value="voted" {{ $statusFilter === 'voted' ? 'selected' : '' }}>Sudah Memilih</option>
                </select>
                <button type="submit"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $statusFilter !== 'all' || $jurusanFilter !== 'all' || $kelasFilter !== 'all')
                    <a href="{{ route('admin.dashboard', ['tab' => 'dpt']) }}"
                       class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-6">NIM</th>
                        <th class="py-3 px-6">Nama Mahasiswa</th>
                        <th class="py-3 px-5">Kelas</th>
                        <th class="py-3 px-5">Jurusan</th>
                        <th class="py-3 px-5">Status Akun</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($voters as $voter)
                        @php
                            $voterPayload = [
                                'updateUrl' => route('admin.voters.update', $voter->id),
                                'resetPasswordUrl' => route('admin.voters.reset-password', $voter->id),
                                'nim' => $voter->nim,
                                'name' => $voter->name,
                                'kelas' => $voter->kelas ?? '',
                                'jurusan' => $voter->jurusan ?? '',
                            ];
                        @endphp
                        <tr>
                            <td class="py-3 px-6 font-semibold text-slate-800">{{ $voter->nim }}</td>
                            <td class="py-3 px-6 text-slate-700">{{ $voter->name }}</td>
                            <td class="py-3 px-5">
                                @if ($voter->kelas)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-700">
                                        {{ $voter->kelas }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-5">
                                @if ($voter->jurusan)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $voter->jurusan === 'Teknik Informatika' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $voter->jurusan }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-5">
                                @if ($voter->has_voted)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        Terkunci (Sudah Memilih)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        Aktif (Belum Memilih)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    <button type="button"
                                            onclick='openEditVoterModal(@json($voterPayload))'
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition cursor-pointer">
                                        Edit / Password
                                    </button>

                                    @if ($voter->has_voted)
                                        <form action="{{ route('admin.voters.reset', $voter->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Reset suara dan buka kunci akun {{ $voter->name }} ({{ $voter->nim }})?');">
                                            @csrf
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-amber-800 bg-amber-100 hover:bg-amber-200 transition cursor-pointer">
                                                Reset Vote
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.voters.destroy', $voter->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus pemilih {{ $voter->name }} ({{ $voter->nim }}) dari DPT?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-sm text-slate-500">
                                Tidak ada data pemilih yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($voters->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $voters->appends(['tab' => 'dpt'])->links() }}
            </div>
        @endif
    </section>
</div>
