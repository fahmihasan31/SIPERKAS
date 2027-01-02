<?php

namespace App\Http\Controllers;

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
        $user = Auth::user();

        $laporan = Laporan::with(['pelapor', 'lokasi', 'petugas'])
            ->when($user->role === 'mahasiswa', fn ($q) => $q->where('id_users', $user->id))
            ->when($user->role === 'petugas', fn ($q) => $q->where('id_petugas', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'mahasiswa'], true), 403);

        $lokasi = Lokasi::orderBy('gedung')->orderBy('lantai')->get();
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.create', compact('lokasi', 'petugasList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'mahasiswa'], true), 403);

        $isAdmin = $user->role === 'admin';

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'id_lokasi' => ['required', 'exists:lokasi,id'],
            'ruangan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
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
                'deskripsi' => filled($validated['deskripsi'] ?? null) ? trim($validated['deskripsi']) : null,
                'status' => $statusAwal,
                'id_users' => Auth::id(),
                'id_lokasi' => $validated['id_lokasi'],
                'ruangan' => $validated['ruangan'],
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

        $redirectRoute = $isAdmin ? 'admin.laporan.index' : 'mahasiswa.laporan.index';

        return redirect()->route($redirectRoute)->with('success', $pesan);
    }

    public function show(Laporan $laporan)
    {
        $this->authorizeView($laporan);

        $laporan->load(['pelapor', 'lokasi', 'petugas', 'riwayat.user']);
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.show', compact('laporan', 'petugasList'));
    }

    public function edit(Laporan $laporan)
    {
        $this->authorizeModifyContent($laporan);

        $lokasi = Lokasi::orderBy('gedung')->orderBy('lantai')->get();
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('laporan.edit', compact('laporan', 'lokasi', 'petugasList'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->role === 'mahasiswa') {
            $this->authorizeModifyContent($laporan);

            $validated = $request->validate([
                'judul' => ['required', 'string', 'max:255'],
                'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                'id_lokasi' => ['required', 'exists:lokasi,id'],
                'ruangan' => ['required', 'string', 'max:255'],
                'deskripsi' => ['nullable', 'string'],
            ], $this->messages());

            DB::transaction(function () use ($request, $laporan, $validated) {
                if ($request->hasFile('foto')) {
                    Storage::disk('public')->delete($laporan->foto);
                    $validated['foto'] = $request->file('foto')->store('laporan', 'public');
                } else {
                    unset($validated['foto']);
                }

                $validated['deskripsi'] = filled($validated['deskripsi'] ?? null) ? trim($validated['deskripsi']) : null;
                $laporan->update($validated);
            });

            return redirect()->route('mahasiswa.laporan.show', $laporan)->with('success', 'Laporan berhasil diperbarui.');
        }

        if ($user->role === 'petugas') {
            abort_unless($laporan->id_petugas === $user->id, 403, 'Laporan ini bukan tugas Anda.');
            abort_unless(in_array($laporan->status, ['diterima', 'progress'], true), 403, 'Status laporan tidak dapat diperbarui lagi.');

            $validated = $request->validate([
                'status' => ['required', Rule::in(['progress', 'selesai'])],
                'catatan' => ['required', 'string', 'max:1000'],
                'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ], $this->messages());

            DB::transaction(function () use ($request, $laporan, $validated) {
                $laporan->update(['status' => $validated['status']]);

                $pathBukti = $request->hasFile('foto_bukti')
                    ? $request->file('foto_bukti')->store('bukti', 'public')
                    : null;

                $this->catatRiwayat($laporan->id, $laporan->status, $validated['catatan'], $pathBukti);
            });

            return redirect()->route('petugas.tugas.show', $laporan)->with('success', 'Status tugas berhasil diperbarui.');
        }

        // Admin: akses penuh
        abort_unless($user->role === 'admin', 403);

        $validated = $request->validate([
            'judul' => ['sometimes', 'required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'id_lokasi' => ['sometimes', 'required', 'exists:lokasi,id'],
            'ruangan' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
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

            if (array_key_exists('deskripsi', $dataUpdate)) {
                $dataUpdate['deskripsi'] = filled($dataUpdate['deskripsi']) ? trim($dataUpdate['deskripsi']) : null;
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

        return redirect()->route('admin.laporan.show', $laporan)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->role === 'mahasiswa') {
            abort_unless($laporan->id_users === $user->id, 403, 'Anda hanya dapat menghapus laporan Anda sendiri.');
            abort_unless($laporan->status === 'verifikasi', 403, 'Laporan hanya dapat dihapus saat status masih Verifikasi.');
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk menghapus laporan.');
        }

        Storage::disk('public')->delete($laporan->foto);
        $laporan->delete();

        $redirectRoute = $user->role === 'admin' ? 'admin.laporan.index' : 'mahasiswa.laporan.index';

        return redirect()->route($redirectRoute)->with('success', 'Laporan berhasil dihapus.');
    }

    private function authorizeView(Laporan $laporan): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'mahasiswa') {
            abort_unless($laporan->id_users === $user->id, 403, 'Anda tidak berhak melihat laporan ini.');
            return;
        }

        if ($user->role === 'petugas') {
            abort_unless($laporan->id_petugas === $user->id, 403, 'Laporan ini tidak ditugaskan kepada Anda.');
            return;
        }

        abort(403);
    }

    private function authorizeModifyContent(Laporan $laporan): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'mahasiswa') {
            abort_unless($laporan->id_users === $user->id, 403, 'Anda hanya dapat mengubah laporan Anda sendiri.');
            abort_unless($laporan->status === 'verifikasi', 403, 'Laporan hanya dapat diubah saat status masih Verifikasi.');
            return;
        }

        abort(403);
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
            return 'Ditugaskan ke ' . ($namaPetugas ?? 'Belum ditugaskan');
        }

        return 'Status diubah menjadi ' . $laporan->status;
    }

    private function messages(): array
    {
        return [
            'judul.required' => 'Nama kerusakan wajib diisi.',
            'foto.required' => 'Foto kerusakan wajib diunggah.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'id_lokasi.required' => 'Gedung dan lantai wajib dipilih.',
            'id_lokasi.exists' => 'Gedung dan lantai yang dipilih tidak valid.',
            'ruangan.required' => 'Nama ruangan wajib diisi.',
            'status.in' => 'Status laporan tidak valid.',
            'id_petugas.exists' => 'Petugas yang dipilih tidak valid atau sedang nonaktif.',
            'catatan.required' => 'Catatan penanganan wajib diisi.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi jika laporan ditolak.',
            'foto_bukti.image' => 'Foto bukti harus berupa gambar.',
            'foto_bukti.mimes' => 'Format foto bukti harus JPG, JPEG, atau PNG.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal 2MB.',
        ];
    }
}
