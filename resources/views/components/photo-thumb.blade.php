@props([
    'report' => [],
    'height' => 'h-56',
])

@php
    $fotoUrl = $report['foto_url'] ?? null;
    $fotoLabel = $report['foto'] ?? 'laporan/foto.jpg';
    $katId = $report['id_kategori'] ?? 1;
    $colors = [
        1 => 'from-amber-50 to-orange-100 text-amber-700',
        2 => 'from-sky-50 to-blue-100 text-sky-700',
        3 => 'from-slate-100 to-slate-200 text-slate-700',
        4 => 'from-orange-50 to-amber-100 text-orange-700',
        5 => 'from-cyan-50 to-sky-100 text-cyan-700',
    ];
    $bg = $colors[$katId] ?? 'from-slate-50 to-slate-100 text-slate-600';
@endphp

@if ($fotoUrl)
    <img src="{{ asset($fotoUrl) }}" alt="{{ $report['judul'] ?? 'Foto Kerusakan' }}"
         class="w-full {{ $height }} object-cover rounded-xl border border-slate-200" />
@else
    <div class="w-full {{ $height }} rounded-xl border border-slate-200 bg-gradient-to-br {{ $bg }} flex flex-col items-center justify-center p-4 text-center">
        <svg class="w-9 h-9 opacity-60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="text-xs font-semibold">{{ $fotoLabel }}</p>
        <p class="text-[11px] opacity-75 mt-0.5">Pratinjau foto kerusakan fasilitas</p>
    </div>
@endif
