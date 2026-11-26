@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
    <div class="card">
        <div class="row" style="align-items: center; justify-content: space-between; margin-bottom: 14px;">
            <div>
                <h1 style="margin-bottom: 4px;">Daftar Proyek Lelang</h1>
                <p class="muted" style="margin: 0;">Temukan proyek IT yang sesuai dengan keahlian Anda.</p>
            </div>
            <div style="flex: 0 0 auto;">
                <a href="{{ route('projects.create') }}" class="btn">+ Pasang Proyek</a>
            </div>
        </div>

        <form class="search-bar" method="GET" action="{{ route('projects.index') }}">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                maxlength="100"
                placeholder="Cari judul, deskripsi, atau kategori proyek..."
            >
            <button type="submit">Cari</button>
            @if ($search !== '')
                <a href="{{ route('projects.index') }}" class="btn btn-sec">Reset</a>
            @endif
        </form>

        @if ($search !== '')
            <p class="muted" style="margin: 10px 0 0;">
                Menampilkan hasil untuk: <strong>{{ $search }}</strong> ({{ $projects->count() }} proyek)
            </p>
        @endif
    </div>

    @if ($projects->isEmpty())
        <div class="card">
            <p class="muted" style="margin: 0;">Belum ada proyek yang tersedia saat ini.</p>
        </div>
    @else
        <div class="card-grid">
            @foreach ($projects as $project)
                <article class="card">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                            <span class="badge badge-cat">
                                {{ $project->kategori?->jenis_proyek ?? 'Umum' }}
                            </span>
                            <span class="badge {{ $project->status === 'open' ? 'badge-open' : 'badge-closed' }}">
                                {{ $project->status }}
                            </span>
                        </div>

                        <h2>
                            <a href="{{ route('projects.show', $project) }}">
                                {{ $project->judul }}
                            </a>
                        </h2>

                        <p class="muted" style="margin: 0 0 12px;">
                            {{ Str::limit($project->deskripsi, 140) }}
                        </p>
                    </div>

                    <div>
                        <div style="border-top: 1px solid #f3f4f6; padding-top: 12px; margin-bottom: 12px;">
                            <div style="font-weight: 600; color: #7a1020; font-size: 0.98rem;">
                                Rp {{ number_format($project->budget_min, 0, ',', '.') }}
                                &ndash;
                                Rp {{ number_format($project->budget_max, 0, ',', '.') }}
                            </div>
                            <div class="muted" style="margin-top: 4px;">
                                Klien: <strong>{{ $project->client?->nama ?? '-' }}</strong><br>
                                Batas lelang: {{ $project->batas_lelang?->format('d M Y') ?? '-' }}<br>
                                Penawaran: {{ $project->bids_count }} bid
                            </div>
                        </div>

                        <a href="{{ route('projects.show', $project) }}" class="btn" style="width: 100%; text-align: center;">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
