@extends('layouts.app')

@section('title', $project->judul)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('projects.index') }}" class="btn btn-sec">&larr; Kembali ke Daftar Proyek</a>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap;">
            <div>
                <span class="badge badge-cat">{{ $project->kategori?->jenis_proyek ?? 'Umum' }}</span>
                <span class="badge {{ $project->status === 'open' ? 'badge-open' : 'badge-closed' }}">
                    {{ $project->status }}
                </span>
            </div>
            <span class="muted">Batas lelang: <strong>{{ $project->batas_lelang?->format('d M Y') ?? '-' }}</strong></span>
        </div>

        <h1 style="margin-top: 12px;">{{ $project->judul }}</h1>

        <p class="muted">
            Klien: <strong>{{ $project->client?->nama ?? '-' }}</strong>
            &bull;
            Budget: <strong>Rp {{ number_format($project->budget_min, 0, ',', '.') }} &ndash; Rp {{ number_format($project->budget_max, 0, ',', '.') }}</strong>
        </p>

        <div style="margin-top: 16px; white-space: pre-line;">{{ $project->deskripsi }}</div>
    </div>

    @php
        $currentUser = auth()->user();
        $isOwner = $currentUser && $currentUser->id === $project->client_id;
        $isDeveloper = $currentUser && $currentUser->role?->nama_role === 'developer';
    @endphp

    <div class="card">
        <h2>Daftar Penawaran ({{ $project->bids->count() }})</h2>

        @if ($project->bids->isEmpty())
            <p class="muted" style="margin-bottom: 0;">Belum ada penawaran masuk untuk proyek ini.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Developer</th>
                        <th>Harga Penawaran</th>
                        <th>Durasi</th>
                        <th>Proposal</th>
                        @if ($isOwner && $project->status === 'open')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($project->bids as $bid)
                        <tr class="{{ $bid->is_winner ? 'winner-row' : '' }}">
                            <td>
                                <strong>{{ $bid->developer?->nama ?? '-' }}</strong>
                                @if ($bid->is_winner)
                                    <span class="badge badge-win">Pemenang</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($bid->harga, 0, ',', '.') }}</td>
                            <td>{{ $bid->durasi }} hari</td>
                            <td style="white-space: pre-line;">{{ $bid->proposal }}</td>
                            @if ($isOwner && $project->status === 'open')
                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('bids.winner', [$project, $bid]) }}"
                                        onsubmit="return confirm('Pilih penawaran ini sebagai pemenang?')"
                                        style="margin: 0;"
                                    >
                                        @csrf
                                        <button type="submit" style="padding: 6px 12px; font-size: 0.85rem;">
                                            Pilih Pemenang
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($isDeveloper)
        <div class="card">
            <h2>Ajukan Penawaran</h2>

            @if ($project->status !== 'open')
                <p class="muted" style="margin-bottom: 0;">
                    Lelang sudah ditutup; penawaran tidak dapat diajukan.
                </p>
            @elseif ($hasBid)
                <p class="muted" style="margin-bottom: 0;">
                    Anda sudah mengajukan penawaran pada proyek ini.
                </p>
            @else
                @if ($errors->any())
                    <div class="flash flash-error">
                        <strong>Terjadi kesalahan input:</strong>
                        <ul style="margin: 6px 0 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bids.store', $project) }}">
                    @csrf

                    <div class="row">
                        <div>
                            <label for="harga">Harga Penawaran (Rp)</label>
                            <input
                                id="harga"
                                type="number"
                                name="harga"
                                value="{{ old('harga') }}"
                                min="1"
                                placeholder="Contoh: 3500000"
                                required
                            >
                            @error('harga')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="durasi">Durasi Pengerjaan (hari)</label>
                            <input
                                id="durasi"
                                type="number"
                                name="durasi"
                                value="{{ old('durasi') }}"
                                min="1"
                                placeholder="Contoh: 14"
                                required
                            >
                            @error('durasi')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="proposal">Proposal Penawaran</label>
                        <textarea
                            id="proposal"
                            name="proposal"
                            maxlength="5000"
                            placeholder="Jelaskan rencana kerja, teknologi yang digunakan, dan pengalaman Anda..."
                            required
                        >{{ old('proposal') }}</textarea>
                        @error('proposal')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-top: 16px;">
                        <button type="submit">Kirim Penawaran</button>
                    </div>
                </form>
            @endif
        </div>
    @elseif (!$currentUser && $project->status === 'open')
        <div class="card">
            <p class="muted" style="margin: 0;">
                <a href="{{ route('login') }}">Masuk</a> sebagai developer untuk mengajukan penawaran pada proyek ini.
            </p>
        </div>
    @endif
@endsection
