@props([
    'statusCounts' => collect(),
    'statuses' => ['verifikasi', 'diterima', 'progress', 'selesai', 'ditolak'],
    'title' => 'Diagram Ringkasan per Status',
    'centerLabel' => 'Total Laporan',
])

@php
    $palette = [
        'verifikasi' => ['label' => 'Verifikasi', 'hex' => '#f59e0b', 'dot' => 'bg-amber-500'],
        'diterima'   => ['label' => 'Diterima',   'hex' => '#0ea5e9', 'dot' => 'bg-sky-500'],
        'progress'   => ['label' => 'Progress',   'hex' => '#6366f1', 'dot' => 'bg-indigo-500'],
        'selesai'    => ['label' => 'Selesai',    'hex' => '#10b981', 'dot' => 'bg-emerald-500'],
        'ditolak'    => ['label' => 'Ditolak',    'hex' => '#f43f5e', 'dot' => 'bg-rose-500'],
    ];

    $items = [];
    $total = 0;
    foreach ($statuses as $key) {
        if (!isset($palette[$key])) {
            continue;
        }
        $count = (int) ($statusCounts[$key] ?? 0);
        $total += $count;
        $items[] = [
            'key'   => $key,
            'label' => $palette[$key]['label'],
            'hex'   => $palette[$key]['hex'],
            'dot'   => $palette[$key]['dot'],
            'count' => $count,
        ];
    }

    $radius = 64;
    $circumference = 2 * M_PI * $radius;
    $offset = 0.0;
    foreach ($items as &$item) {
        $pct = $total > 0 ? ($item['count'] / $total) * 100 : 0;
        $item['pct'] = round($pct);
        $item['arc'] = $total > 0 ? ($item['count'] / $total) * $circumference : 0;
        $item['offset'] = $offset;
        $offset += $item['arc'];
    }
    unset($item);
@endphp

<div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs flex flex-col justify-between" data-status-chart data-total="{{ $total }}" data-default-label="{{ $centerLabel }}">
    <div class="flex items-center justify-between gap-2 mb-4">
        <h3 class="font-bold text-sm text-slate-900">{{ $title }}</h3>
        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
            {{ $total }} data
        </span>
    </div>

    <div class="flex flex-col sm:flex-row items-center gap-6 my-auto">
        {{-- Donut SVG --}}
        <div class="relative w-44 h-44 shrink-0">
            <svg viewBox="0 0 180 180" class="w-full h-full -rotate-90" role="img" aria-label="{{ $title }}">
                {{-- Base Track --}}
                <circle cx="90" cy="90" r="{{ $radius }}" fill="none" stroke-width="22" class="status-chart-track" />

                @if ($total > 0)
                    @foreach ($items as $item)
                        @if ($item['count'] > 0)
                            <circle
                                cx="90"
                                cy="90"
                                r="{{ $radius }}"
                                fill="none"
                                stroke="{{ $item['hex'] }}"
                                stroke-width="22"
                                stroke-dasharray="{{ number_format($item['arc'], 3, '.', '') }} {{ number_format($circumference, 3, '.', '') }}"
                                stroke-dashoffset="-{{ number_format($item['offset'], 3, '.', '') }}"
                                data-chart-slice="{{ $item['key'] }}"
                                data-chart-label="{{ $item['label'] }}"
                                data-chart-count="{{ $item['count'] }}"
                                data-chart-pct="{{ $item['pct'] }}"
                                class="transition-all duration-200 cursor-pointer"
                            />
                        @endif
                    @endforeach
                @endif
            </svg>

            {{-- Center Readout --}}
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-4">
                <span data-chart-center-value class="text-2xl font-extrabold text-slate-900 leading-none">{{ $total }}</span>
                <span data-chart-center-label class="text-[11px] font-medium text-slate-500 mt-1 leading-tight">
                    {{ $total > 0 ? $centerLabel : 'Belum ada data' }}
                </span>
            </div>
        </div>

        {{-- Interactive Legend --}}
        <div class="w-full flex-1 space-y-2">
            @foreach ($items as $item)
                <div data-chart-legend="{{ $item['key'] }}"
                     data-chart-label="{{ $item['label'] }}"
                     data-chart-count="{{ $item['count'] }}"
                     data-chart-pct="{{ $item['pct'] }}"
                     class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $item['dot'] }}"></span>
                        <span class="text-xs font-medium text-slate-700 truncate">{{ $item['label'] }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0 text-xs">
                        <span class="font-bold text-slate-900">{{ $item['count'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
