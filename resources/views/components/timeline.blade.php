@props(['riwayat' => []])

@php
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
            {{ count($riwayat) }} catatan
        </span>
    </div>

    <ol class="relative border-l-2 border-slate-200 ml-2.5 space-y-5">
        @foreach ($riwayat as $idx => $item)
            @php
                $sm = $statusMap[$item['status']] ?? $statusMap['verifikasi'];
                $isLast = $idx === count($riwayat) - 1;
            @endphp
            <li class="ml-5">
                <span class="absolute -left-[9px] w-4 h-4 rounded-full border-2 border-white {{ $sm['dot'] }} {{ $isLast ? 'ring-4 ring-slate-100' : '' }}"></span>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-900">{{ $sm['label'] }}</span>
                    <span class="text-[10px] text-slate-400">{{ $item['created_at'] }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $item['catatan'] }}</p>

                @if (!empty($item['foto_bukti']))
                    <div class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-[11px] text-slate-700 font-medium">
                        <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <span>{{ $item['foto_bukti'] }}</span>
                    </div>
                @endif

                <div class="text-[10px] text-slate-400 mt-1">
                    Oleh: {{ $item['oleh'] }} ({{ $item['role'] }})
                </div>
            </li>
        @endforeach
    </ol>
</div>
