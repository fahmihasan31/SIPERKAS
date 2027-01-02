@props([
    'report' => null,
    'height' => 'h-56',
])

@php
    $isModel = is_object($report);
    $fotoPath = $isModel ? ($report->foto ?? null) : ($report['foto'] ?? null);
    $fotoUrlProp = $isModel ? null : ($report['foto_url'] ?? null);
    $judul = $isModel ? ($report->judul ?? 'Foto Kerusakan') : ($report['judul'] ?? 'Foto Kerusakan');

    $resolvedUrl = null;
    if ($fotoUrlProp && file_exists(public_path($fotoUrlProp))) {
        $resolvedUrl = asset($fotoUrlProp);
    } elseif ($fotoPath) {
        $cleanPath = ltrim($fotoPath, '/');
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
            $resolvedUrl = route('media.show', ['path' => $cleanPath]);
        } elseif (file_exists(public_path('images/' . $cleanPath))) {
            $resolvedUrl = asset('images/' . $cleanPath);
        } elseif (file_exists(public_path($cleanPath))) {
            $resolvedUrl = asset($cleanPath);
        }
    }

    $bg = 'from-slate-50 to-slate-100 text-slate-600';
@endphp

@if ($resolvedUrl)
    <a href="{{ $resolvedUrl }}" target="_blank" title="Klik untuk melihat ukuran penuh"
       class="block w-full rounded-xl border border-slate-200 bg-slate-100 overflow-hidden">
        <img src="{{ $resolvedUrl }}" alt="{{ $judul }}"
             class="w-full h-auto max-h-[420px] object-contain mx-auto block" />
    </a>
@else
    <div class="w-full {{ $height }} rounded-xl border border-slate-200 bg-gradient-to-br {{ $bg }} flex flex-col items-center justify-center p-4 text-center">
        <svg class="w-9 h-9 opacity-60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="text-xs font-semibold">{{ $fotoPath ?: 'Belum ada foto' }}</p>
        <p class="text-[11px] opacity-75 mt-0.5">Pratinjau foto kerusakan fasilitas</p>
    </div>
@endif
