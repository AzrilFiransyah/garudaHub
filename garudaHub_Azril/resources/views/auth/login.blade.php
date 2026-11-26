@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="card" style="max-width: 480px; margin: 24px auto;">
        <h1>Masuk ke Garuda-Hub</h1>
        <p class="muted" style="margin-top: 0;">Masuk menggunakan akun yang sudah terdaftar.</p>

        @if ($errors->any())
            <div class="flash flash-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="100"
                    placeholder="contoh@garudahub.id"
                    required
                    autofocus
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <button type="submit">Masuk</button>
                <span class="muted">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </span>
            </div>
        </form>
    </div>
@endsection
