<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'mahasiswa'])],
            'nim' => ['required_if:role,mahasiswa', 'nullable', 'string', 'max:30', 'unique:users,nim'],
            'alamat' => ['required_if:role,mahasiswa,petugas', 'nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'nim.required_if' => 'NIM wajib diisi untuk mahasiswa.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'alamat.required_if' => 'Alamat wajib diisi untuk mahasiswa dan petugas.',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nim' => $validated['role'] === 'mahasiswa' ? $validated['nim'] : null,
            'alamat' => $validated['alamat'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $tab = $validated['role'] === 'mahasiswa' ? 'mahasiswa' : 'petugas';

        return redirect()->route('admin.master.index', ['tab' => $tab])->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'mahasiswa'])],
            'nim' => [
                'required_if:role,mahasiswa',
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'nim')->ignore($user->id),
            ],
            'alamat' => ['required_if:role,mahasiswa,petugas', 'nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'nim.required_if' => 'NIM wajib diisi untuk mahasiswa.',
            'nim.unique' => 'NIM sudah digunakan oleh mahasiswa lain.',
            'alamat.required_if' => 'Alamat wajib diisi untuk mahasiswa dan petugas.',
            'is_active.required' => 'Status aktif wajib dipilih.',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nim' => $validated['role'] === 'mahasiswa' ? $validated['nim'] : null,
            'alamat' => $validated['alamat'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        $tab = $validated['role'] === 'mahasiswa' ? 'mahasiswa' : 'petugas';

        return redirect()->route('admin.master.index', ['tab' => $tab])->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->laporanDibuat()->exists() || $user->tugasLaporan()->exists() || $user->riwayat()->exists()) {
            return back()->with('error', 'User tidak bisa dihapus karena sudah memiliki data laporan atau riwayat. Silakan nonaktifkan akun saja.');
        }

        $tab = $user->role === 'mahasiswa' ? 'mahasiswa' : 'petugas';
        $user->delete();

        return redirect()->route('admin.master.index', ['tab' => $tab])->with('success', 'User berhasil dihapus.');
    }
}
