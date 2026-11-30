@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
    {{-- Header + Pencarian --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="mb-1 text-2xl font-semibold text-slate-900">Daftar Proyek Lelang</h1>
                <p class="text-sm text-slate-500">Temukan proyek IT yang sesuai dengan keahlian Anda.</p>
            </div>
            <a href="{{ route('projects.create') }}"
               class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-teal-800">
                + Pasang Proyek
            </a>
        </div>

        <form class="flex flex-col gap-2.5 sm:flex-row" method="GET" action="{{ route('projects.index') }}">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                maxlength="100"
                placeholder="Cari judul, deskripsi, atau kategori proyek..."
                class="block w-full flex-1 rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
            >
            <button type="submit"
                    class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-teal-800">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('projects.index') }}"
                   class="rounded-lg bg-slate-600 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-slate-700">
                    Reset
                </a>
            @endif
        </form>

        @if ($search !== '')
            <p class="mt-3 text-sm text-slate-500">
                Menampilkan hasil untuk: <strong class="text-slate-700">{{ $search }}</strong> ({{ $projects->count() }} proyek)
            </p>
        @endif
    </div>

    {{-- Daftar Proyek --}}
    @if ($projects->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-sm text-slate-500">Belum ada proyek yang tersedia saat ini.</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div>
                        <div class="mb-3 flex items-start justify-between gap-2">
                            <span class="inline-block rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                                {{ $project->kategori?->jenis_proyek ?? 'Umum' }}
                            </span>
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize
                                {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $project->status }}
                            </span>
                        </div>

                        <h2 class="mb-2 text-lg font-semibold leading-snug text-slate-900">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-teal-700">
                                {{ $project->judul }}
                            </a>
                        </h2>

                        <p class="mb-3 text-sm text-slate-500">
                            {{ Str::limit($project->deskripsi, 140) }}
                        </p>
                    </div>

                    <div>
                        <div class="mb-3 border-t border-slate-100 pt-3">
                            <div class="text-[0.95rem] font-semibold text-teal-700">
                                Rp {{ number_format($project->budget_min, 0, ',', '.') }}
                                &ndash;
                                Rp {{ number_format($project->budget_max, 0, ',', '.') }}
                            </div>
                            <div class="mt-1 text-sm leading-relaxed text-slate-500">
                                Klien: <strong class="text-slate-700">{{ $project->client?->nama ?? '-' }}</strong><br>
                                Batas lelang: {{ $project->batas_lelang?->format('d M Y') ?? '-' }}<br>
                                Penawaran: {{ $project->bids_count }} bid
                            </div>
                        </div>

                        <a href="{{ route('projects.show', $project) }}"
                           class="block w-full rounded-lg bg-teal-700 px-4 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-teal-800">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection