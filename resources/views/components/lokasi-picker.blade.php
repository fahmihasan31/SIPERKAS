@props([
    'lokasis' => collect(),
    'selectedLokasiId' => null,
    'ruangan' => '',
    'prefix' => 'lap',
])

@php
    $lokasiItems = $lokasis->map(fn ($l) => [
        'id' => (string) $l->id,
        'gedung' => (string) $l->gedung,
        'lantai' => (string) $l->lantai,
        'lantai_label' => $l->lantai_label === '-' ? 'Tidak ada lantai (-)' : $l->lantai_label,
    ])->values();

    $gedungList = $lokasiItems->pluck('gedung')->unique()->values();
    $selectedIdStr = $selectedLokasiId !== null && $selectedLokasiId !== '' ? (string) $selectedLokasiId : '';
    $selectedRecord = $selectedIdStr !== '' ? $lokasiItems->firstWhere('id', $selectedIdStr) : null;
    $selectedGedung = $selectedRecord['gedung'] ?? '';
    $initialLantais = $selectedGedung !== ''
        ? $lokasiItems->where('gedung', $selectedGedung)->values()
        : collect();
@endphp

<div class="space-y-4"
     data-lokasi-picker
     data-lokasi-list="{{ json_encode($lokasiItems, JSON_UNESCAPED_UNICODE) }}"
     data-selected-id="{{ $selectedIdStr }}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="{{ $prefix }}-gedung" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Gedung / Area <span class="text-rose-500">*</span>
            </label>
            <select id="{{ $prefix }}-gedung" data-lokasi-gedung required
                    class="w-full px-3.5 py-2.5 rounded-xl border @error('id_lokasi') border-rose-400 @else border-slate-300 @enderror text-sm bg-white ring-brand">
                <option value="">-- Pilih Gedung / Area --</option>
                @foreach ($gedungList as $g)
                    <option value="{{ $g }}" {{ $selectedGedung === $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $prefix }}-lantai" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Lantai <span class="text-rose-500">*</span>
            </label>
            <select id="{{ $prefix }}-lantai" name="id_lokasi" data-lokasi-lantai required
                    {{ $selectedGedung === '' ? 'disabled' : '' }}
                    class="w-full px-3.5 py-2.5 rounded-xl border @error('id_lokasi') border-rose-400 @else border-slate-300 @enderror text-sm bg-white ring-brand disabled:opacity-60 disabled:cursor-not-allowed">
                @if ($selectedGedung === '')
                    <option value="">-- Pilih Gedung dulu --</option>
                @else
                    @if ($initialLantais->count() > 1)
                        <option value="">-- Pilih Lantai --</option>
                    @endif
                    @foreach ($initialLantais as $item)
                        <option value="{{ $item['id'] }}" {{ ($selectedIdStr === $item['id'] || $initialLantais->count() === 1) ? 'selected' : '' }}>
                            {{ $item['lantai_label'] }}
                        </option>
                    @endforeach
                @endif
            </select>
            @error('id_lokasi') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="{{ $prefix }}-ruangan" class="block text-xs font-semibold text-slate-700 mb-1.5">
            Ruangan <span class="text-rose-500">*</span>
        </label>
        <input type="text" id="{{ $prefix }}-ruangan" name="ruangan" value="{{ $ruangan }}" required
               placeholder="Contoh: Ruang 201, Lab Komputer, Toilet Pria..."
               class="w-full px-3.5 py-2.5 rounded-xl border @error('ruangan') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand" />
        @error('ruangan') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>
