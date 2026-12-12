<section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-extrabold text-slate-900">Audit Log Aktivitas Admin</h2>
        <p class="text-xs text-slate-500">Menampilkan 25 catatan aktivitas administratif terbaru untuk transparansi KPUM.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <th class="py-3 px-6">Waktu</th>
                    <th class="py-3 px-6">Admin</th>
                    <th class="py-3 px-6">Aksi</th>
                    <th class="py-3 px-6">Keterangan</th>
                    <th class="py-3 px-6">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($auditLogs as $log)
                    <tr>
                        <td class="py-3 px-6 text-xs text-slate-500 whitespace-nowrap">
                            {{ $log->created_at->format('d M Y H:i:s') }}
                        </td>
                        <td class="py-3 px-6 text-xs font-semibold text-slate-800 whitespace-nowrap">
                            {{ $log->admin ? $log->admin->name . ' (' . $log->admin->nim . ')' : 'Sistem' }}
                        </td>
                        <td class="py-3 px-6">
                            <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-700">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-xs text-slate-700">{{ $log->description }}</td>
                        <td class="py-3 px-6 text-xs text-slate-400 whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 px-6 text-center text-sm text-slate-500">
                            Belum ada aktivitas admin yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
