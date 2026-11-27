<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Search by name or email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        // Filter by RW
        if ($rw = $request->input('rw')) {
            $query->where('rw', $rw);
        }

        $users = $query->orderBy('role', 'asc')
                       ->orderBy('name', 'asc')
                       ->paginate(10)
                       ->withQueryString();

        $roleCounts = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'bendahara' => User::where('role', 'bendahara')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'ketua_rw' => User::where('role', 'ketua_rw')->count(),
        ];

        return view('pengguna.index', compact('users', 'roleCounts'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        return view('pengguna.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'bendahara', 'petugas', 'ketua_rw'])],
            'rw' => [
                'nullable',
                'string',
                'max:10',
                Rule::requiredIf($request->input('role') === 'ketua_rw'),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'role.required' => 'Peran (role) pengguna wajib dipilih.',
            'rw.required_if' => 'Nomor RW wajib diisi jika peran pengguna adalah Ketua RW.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        // Clear RW if role is not ketua_rw
        if ($validated['role'] !== 'ketua_rw' && empty($validated['rw'])) {
            $validated['rw'] = null;
        }

        User::create($validated);

        return redirect()->route('pengguna.index')->with(
            'success',
            'Pengguna baru berhasil ditambahkan.'
        );
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('pengguna.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'bendahara', 'petugas', 'ketua_rw'])],
            'rw' => [
                'nullable',
                'string',
                'max:10',
                Rule::requiredIf($request->input('role') === 'ketua_rw'),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah digunakan pengguna lain.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'role.required' => 'Peran (role) pengguna wajib dipilih.',
            'rw.required_if' => 'Nomor RW wajib diisi jika peran pengguna adalah Ketua RW.',
        ]);

        // Guard: Prevent admin from deactivating or demoting themselves
        if ($user->id === Auth::id()) {
            if ($validated['role'] !== 'admin') {
                return back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
            }
            if (!$request->boolean('is_active', true)) {
                return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
            }
        }

        // Handle password update
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($validated['role'] !== 'ketua_rw' && empty($validated['rw'])) {
            $validated['rw'] = null;
        }

        $user->update($validated);

        return redirect()->route('pengguna.index')->with(
            'success',
            'Data pengguna ' . $user->name . ' berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Guard 1: Prevent user from deleting self
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Guard 2: Prevent deleting the last active admin
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus Administrator terakhir di sistem.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('pengguna.index')->with(
            'success',
            'Pengguna ' . $userName . ' berhasil dihapus.'
        );
    }
}
