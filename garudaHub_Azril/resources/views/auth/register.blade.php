@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="card" style="max-width: 520px; margin: 24px auto;">
        <h1>Daftar Akun Baru</h1>
        <p class="muted" style="margin-top: 0;">Bergabung sebagai Client atau Developer di Garuda-Hub.</p>

        @if ($errors->any())
            <div class="flash flash-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 6px 0 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <label for="nama">Nama Lengkap</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    maxlength="100"
                    placeholder="Nama lengkap Anda"
                    required
                    autofocus
                >
                @error('nama')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="100"
                    placeholder="nama@email.com"
                    required
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="role_id">Daftar Sebagai</label>
                <select id="role_id" name="role_id" required>
                    <option value="">-- Pilih Peran --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                            {{ ucfirst($role->nama_role) }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password">Password (minimal 8 karakter)</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <button type="submit">Daftar</button>
                <span class="muted">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </span>
            </div>
        </form>
    </div>
@endsection
