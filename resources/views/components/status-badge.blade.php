@props(['status' => 'verifikasi'])

@php
    $map = [
        'verifikasi' => ['label' => 'Verifikasi', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
        'diterima'   => ['label' => 'Diterima',   'badge' => 'bg-sky-50 text-sky-700 border-sky-200',       'dot' => 'bg-sky-500'],
        'ditolak'    => ['label' => 'Ditolak',    'badge' => 'bg-rose-50 text-rose-700 border-rose-200',    'dot' => 'bg-rose-500'],
        'progress'   => ['label' => 'Progress',   'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'dot' => 'bg-indigo-500'],
        'selesai'    => ['label' => 'Selesai',    'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
    ];
    $meta = $map[$status] ?? $map['verifikasi'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . $meta['badge']]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $meta['dot'] }}"></span>
    {{ $meta['label'] }}
</span>
