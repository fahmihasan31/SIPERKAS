<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = Laporan::with(['pelapor', 'kategori', 'lokasi', 'petugas'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('id_kategori'), fn ($q) => $q->where('id_kategori', $request->id_kategori))
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama')->get();

        return view('laporan.index', compact('laporan', 'kategori'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama')->get();
        $lokasi = Lokasi::orderBy('gedung')->orderBy('lantai')->get();
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.create', compact('kategori', 'lokasi', 'petugasList'));
    }

    public function store(Request $request)
    {
        $isAdmin = Auth::user()->role === 'admin';

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'id_lokasi' => ['required', 'exists:lokasi,id'],
            'id_kategori' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['required', 'string'],
            'id_petugas' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'petugas')->where('is_active', true)),
            ],
        ], $this->messages());

        DB::transaction(function () use ($request, $validated, $isAdmin) {
            $statusAwal = $isAdmin ? 'diterima' : 'verifikasi';
            $idPetugas = $isAdmin ? ($validated['id_petugas'] ?? null) : null;

            $laporan = Laporan::create([
                'judul' => $validated['judul'],
                'foto' => $request->file('foto')->store('laporan', 'public'),
                'deskripsi' => $validated['deskripsi'],
                'status' => $statusAwal,
                'id_users' => Auth::id(),
                'id_kategori' => $validated['id_kategori'],
                'id_lokasi' => $validated['id_lokasi'],
                'id_petugas' => $idPetugas,
            ]);

            $this->catatRiwayat(
                $laporan->id,
                $statusAwal,
                $isAdmin ? 'Laporan dibuat dan langsung diterima oleh admin' : 'Laporan dibuat'
            );

            if ($isAdmin && $idPetugas) {
                $namaPetugas = User::whereKey($idPetugas)->value('nama');
                $this->catatRiwayat($laporan->id, 'diterima', 'Ditugaskan ke ' . $namaPetugas);
            }
        });

        $pesan = $isAdmin
            ? 'Laporan berhasil dibuat dan langsung diterima.'
            : 'Laporan berhasil dibuat dan menunggu verifikasi.';

        return redirect()->route('laporan.index')->with('success', $pesan);
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['pelapor', 'kategori', 'lokasi', 'petugas', 'riwayat.user']);
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.show', compact('laporan', 'petugasList'));
    }

    public function edit(Laporan $laporan)
    {
        $kategori = Kategori::orderBy('nama')->get();
        $lokasi = Lokasi::orderBy('gedung')->orderBy('lantai')->get();
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.edit', compact('laporan', 'kategori', 'lokasi', 'petugasList'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'judul' => ['sometimes', 'required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'id_lokasi' => ['sometimes', 'required', 'exists:lokasi,id'],
            'id_kategori' => ['sometimes', 'required', 'exists:kategori,id'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', Rule::in(['verifikasi', 'diterima', 'ditolak', 'progress', 'selesai'])],
            'id_petugas' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'petugas')->where('is_active', true)),
            ],
            'catatan' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], $this->messages());

        DB::transaction(function () use ($request, $laporan, $validated) {
            $dataUpdate = collect($validated)->except(['catatan', 'foto_bukti'])->toArray();

            if ($request->hasFile('foto')) {
                Storage::disk('public')->delete($laporan->foto);
                $dataUpdate['foto'] = $request->file('foto')->store('laporan', 'public');
            } else {
                unset($dataUpdate['foto']);
            }

            $statusBerubah = isset($validated['status']) && $validated['status'] !== $laporan->status;
            $petugasBerubah = array_key_exists('id_petugas', $validated) && $validated['id_petugas'] != $laporan->id_petugas;

            $laporan->update($dataUpdate);

            if ($statusBerubah || $petugasBerubah) {
                $pathBukti = $request->hasFile('foto_bukti')
                    ? $request->file('foto_bukti')->store('bukti', 'public')
                    : null;

                $catatan = $this->buatCatatanRiwayat($laporan, $validated, $statusBerubah, $petugasBerubah);

                $this->catatRiwayat($laporan->id, $laporan->status, $catatan, $pathBukti);
            }
        });

        return redirect()->route('laporan.show', $laporan)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        Storage::disk('public')->delete($laporan->foto);
        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    private function catatRiwayat(int $laporanId, string $status, string $catatan, ?string $fotoBukti = null): void
    {
        Riwayat::create([
            'id_laporan' => $laporanId,
            'status' => $status,
            'catatan' => $catatan,
            'foto_bukti' => $fotoBukti,
            'id_users' => Auth::id(),
        ]);
    }

    private function buatCatatanRiwayat(Laporan $laporan, array $validated, bool $statusBerubah, bool $petugasBerubah): string
    {
        if (!empty($validated['catatan'])) {
            $catatan = $validated['catatan'];
            return ($validated['status'] ?? null) === 'ditolak' && !str_starts_with($catatan, 'Ditolak:')
                ? 'Ditolak: ' . $catatan
                : $catatan;
        }

        if ($petugasBerubah && !$statusBerubah) {
            $namaPetugas = User::whereKey($validated['id_petugas'])->value('nama');
            return 'Ditugaskan ke ' . $namaPetugas;
        }

        return 'Status diubah menjadi ' . $laporan->status;
    }

    private function messages(): array
    {
        return [
            'judul.required' => 'Judul laporan wajib diisi.',
            'foto.required' => 'Foto kerusakan wajib diunggah.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'id_lokasi.required' => 'Lokasi wajib dipilih.',
            'id_lokasi.exists' => 'Lokasi yang dipilih tidak valid.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi kerusakan wajib diisi.',
            'status.in' => 'Status laporan tidak valid.',
            'id_petugas.exists' => 'Petugas yang dipilih tidak valid atau sedang nonaktif.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi jika laporan ditolak.',
            'foto_bukti.image' => 'Foto bukti harus berupa gambar.',
            'foto_bukti.mimes' => 'Format foto bukti harus JPG, JPEG, atau PNG.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal 2MB.',
        ];
    }
}
