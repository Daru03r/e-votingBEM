<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Kolom Kiri: Form Tambah Kandidat Baru -->
    <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <h2 class="text-lg font-extrabold text-slate-900">Tambah Kandidat Baru</h2>
        <p class="text-xs text-slate-500 mt-1 mb-5">
            Kandidat yang ditambahkan akan langsung muncul di halaman Dashboard dan halaman Voting.
        </p>

        <form action="{{ route('admin.candidates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Kategori Pemilihan
                    </label>
                    <select name="election_type" id="createElectionType" onchange="toggleWakilField('create')"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="bem" {{ old('election_type', 'bem') === 'bem' ? 'selected' : '' }}>Ketua & Wakil BEM</option>
                        <option value="mpm" {{ old('election_type') === 'mpm' ? 'selected' : '' }}>Ketua MPM</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Urut Paslon
                    </label>
                    <input type="number" name="nomor_urut" min="1" value="{{ old('nomor_urut') }}" required
                           placeholder="Contoh: 1"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Calon Ketua
                    </label>
                    <input type="text" name="ketua_name" value="{{ old('ketua_name') }}" required
                           placeholder="Nama lengkap ketua"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div id="createWakilWrapper">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nama Calon Wakil
                    </label>
                    <input type="text" id="createWakilInput" name="wakil_name" value="{{ old('wakil_name') }}" required
                           placeholder="Nama lengkap wakil"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Foto Paslon (JPG, PNG, WEBP — Maks. 2MB)
                </label>
                <div class="flex items-center gap-3">
                    <img id="createPhotoPreview" src="" alt="Preview"
                         class="hidden w-14 h-14 rounded-xl object-cover object-top border border-slate-200 shrink-0 bg-slate-100">
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                           onchange="previewSelectedPhoto(this, 'createPhotoPreview')"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-300 rounded-xl p-1.5 cursor-pointer">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Visi
                </label>
                <textarea name="visi" rows="2" required
                          placeholder="Tuliskan visi pasangan calon..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('visi') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Misi (1 baris = 1 poin misi)
                </label>
                <textarea name="misi" rows="4" required
                          placeholder="1. Poin misi pertama&#10;2. Poin misi kedua&#10;3. Poin misi ketiga"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('misi') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition-colors cursor-pointer">
                + Simpan & Tampilkan Kandidat
            </button>
        </form>
    </section>

    <!-- Kolom Kanan: Daftar Kandidat -->
    <section class="lg:col-span-7 space-y-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Daftar Kandidat Aktif</h2>
            <p class="text-xs text-slate-500">Klik <strong>Ganti / Edit</strong> untuk mengubah foto, nama, visi, atau misi, atau <strong>Hapus</strong> untuk menghapus kandidat.</p>
        </div>

        @forelse ($candidates as $candidate)
            @php
                $nomorFormatted = $candidate->formattedNumber();
                $fotoUrl = $candidate->photoUrl(300);
                $editPayload = [
                    'updateUrl' => route('admin.candidates.update', $candidate->id),
                    'election_type' => $candidate->election_type ?? 'bem',
                    'nomor_urut' => $candidate->nomor_urut,
                    'ketua_name' => $candidate->ketua_name,
                    'wakil_name' => $candidate->wakil_name ?? '',
                    'visi' => $candidate->visi,
                    'misi' => $candidate->misi,
                    'photoUrl' => $fotoUrl,
                    'hasPhoto' => (bool) $candidate->photo,
                ];
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row gap-5 items-start justify-between">
                <div class="flex flex-col sm:flex-row gap-4 items-start min-w-0 flex-grow">
                    <img src="{{ $fotoUrl }}"
                         alt="Paslon {{ $nomorFormatted }}"
                         class="w-24 h-24 rounded-xl object-cover object-top border border-slate-200 shrink-0 bg-slate-100">

                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ ($candidate->election_type ?? 'bem') === 'mpm' ? 'bg-amber-100 text-amber-800' : 'bg-slate-900 text-white' }}">
                                {{ strtoupper($candidate->election_type ?? 'bem') }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-indigo-600 text-white">
                                NO. {{ $nomorFormatted }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                {{ $candidate->votes_count }} Suara
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-slate-900">
                            {{ $candidate->displayNames() }}
                        </h3>

                        <p class="text-xs text-slate-600 line-clamp-2">
                            <strong class="text-slate-800">Visi:</strong> {{ $candidate->visi }}
                        </p>
                        <p class="text-xs text-slate-500 whitespace-pre-line line-clamp-2">
                            <strong class="text-slate-700">Misi:</strong> {{ $candidate->misi }}
                        </p>
                    </div>
                </div>

                <!-- Aksi Ganti & Hapus -->
                <div class="flex sm:flex-col gap-2 shrink-0 w-full sm:w-auto justify-end">
                    <button type="button"
                            onclick='openEditCandidateModal(@json($editPayload))'
                            class="px-3.5 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition cursor-pointer">
                        Ganti / Edit
                    </button>

                    <form action="{{ route('admin.candidates.destroy', $candidate->id) }}" method="POST"
                          onsubmit="return confirm('Hapus Paslon No. {{ $nomorFormatted }} ({{ $candidate->ketua_name }} & {{ $candidate->wakil_name }})?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-3.5 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada kandidat yang terdaftar. Tambahkan kandidat baru pada form di samping.
            </div>
        @endforelse
    </section>
</div>
