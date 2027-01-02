@props(['riwayat' => []])

@php
    $items = collect($riwayat)->values();
    $statusMap = [
        'verifikasi' => ['label' => 'Verifikasi', 'dot' => 'bg-amber-500'],
        'diterima'   => ['label' => 'Diterima',   'dot' => 'bg-sky-500'],
        'ditolak'    => ['label' => 'Ditolak',    'dot' => 'bg-rose-500'],
        'progress'   => ['label' => 'Progress',   'dot' => 'bg-indigo-500'],
        'selesai'    => ['label' => 'Selesai',    'dot' => 'bg-emerald-500'],
    ];
@endphp

<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <div class="flex items-center justify-between mb-4">
        <h4 class="font-bold text-sm text-slate-900 flex items-center gap-2">
            <svg class="w-4 h-4 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Riwayat Penanganan</span>
        </h4>
        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
            {{ $items->count() }} catatan
        </span>
    </div>

    @if ($items->isEmpty())
        <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat penanganan.</p>
    @else
        <ol class="relative border-l-2 border-slate-200 ml-2.5 space-y-5">
            @foreach ($items as $idx => $item)
                @php
                    $isObj = is_object($item);
                    $status = $isObj ? $item->status : ($item['status'] ?? 'verifikasi');
                    $catatan = $isObj ? $item->catatan : ($item['catatan'] ?? '-');
                    $fotoBukti = $isObj ? $item->foto_bukti : ($item['foto_bukti'] ?? null);
                    $oleh = $isObj ? ($item->user?->nama ?? '-') : ($item['oleh'] ?? '-');
                    $actorRole = $isObj ? ($item->user?->role ?? '') : ($item['role'] ?? '');
                    $createdAt = $isObj
                        ? ($item->created_at?->format('d M Y, H:i') ?? '-')
                        : ($item['created_at'] ?? '-');
                    $sm = $statusMap[$status] ?? $statusMap['verifikasi'];
                    $isLast = $idx === $items->count() - 1;
                    $buktiExists = $fotoBukti && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoBukti);
                @endphp
                <li class="ml-5">
                    <span class="absolute -left-[9px] w-4 h-4 rounded-full border-2 border-white {{ $sm['dot'] }} {{ $isLast ? 'ring-4 ring-slate-100' : '' }}"></span>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-900">{{ $sm['label'] }}</span>
                        <span class="text-[10px] text-slate-400">{{ $createdAt }}</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $catatan }}</p>

                    @if (!empty($fotoBukti))
                        @if ($buktiExists)
                            <a href="{{ route('media.show', ['path' => ltrim($fotoBukti, '/')]) }}" target="_blank"
                               class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-[11px] text-brand font-medium transition">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                <span>Lihat Foto Bukti</span>
                            </a>
                        @else
                            <div class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-[11px] text-slate-700 font-medium">
                                <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                <span>{{ $fotoBukti }}</span>
                            </div>
                        @endif
                    @endif

                    <div class="text-[10px] text-slate-400 mt-1">
                        Oleh: {{ $oleh }} ({{ $actorRole }})
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</div>
