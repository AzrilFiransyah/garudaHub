<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = $request->user();
            $user->loadMissing('role');

            if ($user->role?->nama_role === 'admin') {
                return redirect()
                    ->route('admin.index')
                    ->with('success', 'Selamat datang kembali, ' . $user->nama . '!');
            }

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->nama . '!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    /**
     * Tampilkan halaman registrasi.
     */
    public function showRegister(): View
    {
        $roles = Role::whereIn('nama_role', ['client', 'developer'])
            ->orderBy('nama_role')
            ->get();

        return view('auth.register', compact('roles'));
    }

    /**
     * Proses pendaftaran user baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $allowedRoleIds = Role::whereIn('nama_role', ['client', 'developer'])
            ->pluck('id')
            ->all();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:72', 'confirmed'],
            'role_id' => ['required', Rule::in($allowedRoleIds)],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role_id' => $validated['role_id'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang, ' . $user->nama . '!');
    }

    /**
     * Logout user dan hapus sesi.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah keluar.');
    }
}
