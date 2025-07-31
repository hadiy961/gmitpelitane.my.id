<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StorePenggunaRequest;
use App\Http\Requests\UpdatePenggunaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class PenggunaController extends Controller
{
    public function index()
    {
        $data = User::with('roles')->latest()->get();
        return view('dashboard.pengguna.index', compact('data'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('dashboard.pengguna.create', compact('roles'));
    }

    public function store(StorePenggunaRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'email_verified_at' => now(), // Auto verify untuk admin yang membuat
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('dashboard.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = User::with('roles')->findOrFail($id);
        return view('dashboard.pengguna.show', compact('item'));
    }

    public function edit($id)
    {
        $item = User::with('roles')->findOrFail($id);
        $roles = Role::all();
        return view('dashboard.pengguna.edit', compact('item', 'roles'));
    }

    public function update(UpdatePenggunaRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validated();

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        // Update role
        $user->syncRoles([$validated['role']]);

        return redirect()->route('dashboard.pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting current authenticated user
        if ($user->id === auth()->id()) {
            return redirect()->route('dashboard.pengguna.index')->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('dashboard.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
