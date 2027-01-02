@props([
    'statusCounts' => collect(),
    'statuses' => ['verifikasi', 'diterima', 'progress', 'selesai', 'ditolak'],
    'title' => 'Ringkasan per Status',
    'subtitle' => 'Distribusi jumlah laporan saat ini',
    'filterRoute' => null,
])

@php
    $palette = [
        'verifikasi' => ['label' => 'Verifikasi', 'dot' => 'bg-amber-500',   'pill' => 'bg-amber-50 text-amber-700'],
        'diterima'   => ['label' => 'Diterima',   'dot' => 'bg-sky-500',     'pill' => 'bg-sky-50 text-sky-700'],
        'progress'   => ['label' => 'Progress',   'dot' => 'bg-indigo-500',  'pill' => 'bg-indigo-50 text-indigo-700'],
        'selesai'    => ['label' => 'Selesai',    'dot' => 'bg-emerald-500', 'pill' => 'bg-emerald-50 text-emerald-700'],
        'ditolak'    => ['label' => 'Ditolak',    'dot' => 'bg-rose-500',    'pill' => 'bg-rose-50 text-rose-700'],
    ];

    $total = 0;
    $maxCount = 0;
    foreach ($statuses as $k) {
        $c = (int) ($statusCounts[$k] ?? 0);
        $total += $c;
        if ($c > $maxCount) {
            $maxCount = $c;
        }
    }
@endphp

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </span>
            <div class="min-w-0">
                <h3 class="font-bold text-sm text-slate-900 truncate">{{ $title }}</h3>
                <p class="text-[11px] text-slate-500 truncate">{{ $subtitle }}</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold tabular-nums shrink-0">
            Total {{ $total }}
        </span>
    </div>

    <div class="p-5 flex-1 flex flex-col justify-center space-y-3">
        @foreach ($statuses as $k)
            @if (isset($palette[$k]))
                @php
                    $cnt = (int) ($statusCounts[$k] ?? 0);
                    $barWidth = $maxCount > 0 ? round(($cnt / $maxCount) * 100) : 0;
                    $tag = $filterRoute ? 'a' : 'div';
                @endphp
                <{{ $tag }}
                    @if ($filterRoute) href="{{ route($filterRoute, ['status' => $k]) }}" @endif
                    class="block rounded-xl px-3 py-2 -mx-3 {{ $filterRoute ? 'hover:bg-slate-50 transition' : '' }}">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $palette[$k]['dot'] }}"></span>
                            <span class="text-xs font-semibold text-slate-700 truncate">{{ $palette[$k]['label'] }}</span>
                        </div>
                        <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-md text-xs font-bold tabular-nums {{ $cnt > 0 ? $palette[$k]['pill'] : 'bg-slate-100 text-slate-500' }}">
                            {{ $cnt }}
                        </span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $palette[$k]['dot'] }} rounded-full transition-all duration-300" style="width: {{ $barWidth }}%"></div>
                    </div>
                </{{ $tag }}>
            @endif
        @endforeach
    </div>
</div>
