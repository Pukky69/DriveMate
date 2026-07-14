<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Pastikan ini diimpor untuk validasi unique di update

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua user dengan pagination
        $users = User::paginate(10); // Sesuaikan jumlah pagination jika perlu

        // Mengembalikan view untuk daftar user
        // Pastikan path view ini sesuai dengan file users.blade.php Anda
        // Contoh: return view('backend.users.index', compact('users'));
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengembalikan view untuk form penambahan user baru
        // Pastikan file ini ada: resources/views/users/create.blade.php
        // Contoh: return view('backend.users.create');
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' membutuhkan field password_confirmation di form
            'is_admin' => 'boolean', // Ini akan menjadi 0 atau 1 dari checkbox
        ]);

        // Buat user baru di database
        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'is_admin' => $request->has('is_admin') ? 1 : 0, // Set is_admin berdasarkan checkbox
        ]);

        // Redirect kembali ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user) // Menggunakan Route Model Binding
    {
        // Biasanya untuk menampilkan detail satu user
        // Pastikan file ini ada: resources/views/users/show.blade.php
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user) // Menggunakan Route Model Binding
    {
        // <<< METODE 'edit' YANG DIBUTUHKAN ADA DI SINI >>>
        // Mengembalikan view untuk form edit user
        // Pastikan file ini ada: resources/views/users/edit.blade.php
        // Contoh: return view('backend.users.edit', compact('user'));
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user) // Menggunakan Route Model Binding
    {
        // Validasi input dari form update
        $rules = [
            'name' => 'required|string|max:255',
            // Pastikan email unik kecuali untuk user yang sedang diedit
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'is_admin' => 'boolean',
        ];

        // Hanya validasi password jika diisi (opsional, user bisa tidak mengubah password)
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $validatedData = $request->validate($rules);

        // Update data user
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->is_admin = $request->has('is_admin') ? 1 : 0;

        if ($request->filled('password')) {
            $user->password = Hash::make($validatedData['password']);
        }

        $user->save();

        // Redirect kembali ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user) // Menggunakan Route Model Binding
    {
        // Hapus user dari database
        $user->delete();

        // Redirect kembali ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}