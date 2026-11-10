<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WarkopUserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->orderBy('name')->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => true,
            // Otomatis di-hash melalui cast `hashed` di model User.
            'password' => $data['password'],
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        DB::transaction(function () use ($user, $data, $request): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $isActive = (bool) $data['is_active'];

            if ($user->id === $request->user()->id && ($data['role'] !== 'admin' || ! $isActive)) {
                throw ValidationException::withMessages([
                    'role' => 'Anda tidak bisa menurunkan role atau menonaktifkan akun Admin sendiri.',
                ]);
            }

            if ($user->isAdmin() && $user->is_active && ($data['role'] !== 'admin' || ! $isActive)) {
                $activeAdmins = User::query()->where('role', 'admin')->where('is_active', true)
                    ->lockForUpdate()->get(['id']);
                if ($activeAdmins->count() <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'Minimal satu akun Admin aktif harus tetap tersedia.',
                    ]);
                }
            }

            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'is_active' => $isActive,
            ]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();
        });

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }
}
