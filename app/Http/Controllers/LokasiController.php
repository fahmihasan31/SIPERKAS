<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::withCount('laporan')
            ->orderBy('gedung')
            ->orderBy('lantai')
            ->get();

        return view('lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateLokasi($request);

        Lokasi::create($validated);

        return redirect()->route('admin.master.index', ['tab' => 'lokasi'])->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $this->validateLokasi($request, $lokasi->id);

        $lokasi->update($validated);

        return redirect()->route('admin.master.index', ['tab' => 'lokasi'])->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->laporan()->exists()) {
            return back()->with('error', 'Lokasi tidak bisa dihapus karena sudah digunakan pada laporan.');
        }

        $lokasi->delete();

        return redirect()->route('admin.master.index', ['tab' => 'lokasi'])->with('success', 'Lokasi berhasil dihapus.');
    }

    private function validateLokasi(Request $request, ?int $ignoreId = null): array
    {
        $lantaiInput = trim((string) $request->input('lantai', ''));
        $request->merge(['lantai' => $lantaiInput === '' ? '-' : $lantaiInput]);

        $uniqueRule = Rule::unique('lokasi')->where(fn ($q) => $q
            ->where('gedung', $request->gedung)
        );

        if ($ignoreId) {
            $uniqueRule->ignore($ignoreId);
        }

        return $request->validate([
            'gedung' => ['required', 'string', 'max:255'],
            'lantai' => ['required', 'string', 'max:50', $uniqueRule],
        ], [
            'gedung.required' => 'Nama gedung wajib diisi.',
            'lantai.required' => 'Lantai wajib diisi.',
            'lantai.unique' => 'Lokasi dengan kombinasi gedung dan lantai tersebut sudah ada.',
        ]);
    }
}
