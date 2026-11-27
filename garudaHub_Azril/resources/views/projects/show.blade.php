@extends('layouts.app')

@section('title', $project->judul)

@section('content')
    <div class="mb-4">
        <a href="{{ route('projects.index') }}"
           class="inline-block rounded-lg bg-slate-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700">
            &larr; Kembali ke Daftar Proyek
        </a>
    </div>

    {{-- Detail Proyek --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-block rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                    {{ $project->kategori?->jenis_proyek ?? 'Umum' }}
                </span>
                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize
                    {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                    {{ $project->status }}
                </span>
            </div>
            <span class="text-sm text-slate-500">
                Batas lelang: <strong class="text-slate-700">{{ $project->batas_lelang?->format('d M Y') ?? '-' }}</strong>
            </span>
        </div>

        <h1 class="mt-3 text-2xl font-semibold text-slate-900">{{ $project->judul }}</h1>

        <p class="mt-1 text-sm text-slate-500">
            Klien: <strong class="text-slate-700">{{ $project->client?->nama ?? '-' }}</strong>
            &bull;
            Budget:
            <strong class="text-teal-700">
                Rp {{ number_format($project->budget_min, 0, ',', '.') }} &ndash; Rp {{ number_format($project->budget_max, 0, ',', '.') }}
            </strong>
        </p>

        <div class="mt-5 whitespace-pre-line leading-relaxed text-slate-700">{{ $project->deskripsi }}</div>
    </div>

    @php
        $currentUser = auth()->user();
        $isOwner = $currentUser && $currentUser->id === $project->client_id;
        $isDeveloper = $currentUser && $currentUser->role?->nama_role === 'developer';
    @endphp

    {{-- Daftar Penawaran --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">Daftar Penawaran ({{ $project->bids->count() }})</h2>

        @if ($project->bids->isEmpty())
            <p class="text-sm text-slate-500">Belum ada penawaran masuk untuk proyek ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left text-slate-600">
                            <th class="border-b border-slate-200 px-3 py-2.5 font-semibold">Developer</th>
                            <th class="border-b border-slate-200 px-3 py-2.5 font-semibold">Harga Penawaran</th>
                            <th class="border-b border-slate-200 px-3 py-2.5 font-semibold">Durasi</th>
                            <th class="border-b border-slate-200 px-3 py-2.5 font-semibold">Proposal</th>
                            @if ($isOwner && $project->status === 'open')
                                <th class="border-b border-slate-200 px-3 py-2.5 font-semibold">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->bids as $bid)
                            <tr class="{{ $bid->is_winner ? 'bg-amber-50' : '' }}">
                                <td class="border-b border-slate-200 px-3 py-2.5 align-top">
                                    <strong class="text-slate-800">{{ $bid->developer?->nama ?? '-' }}</strong>
                                    @if ($bid->is_winner)
                                        <span class="ml-1 inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                            Pemenang
                                        </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap border-b border-slate-200 px-3 py-2.5 align-top text-slate-700">
                                    Rp {{ number_format($bid->harga, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap border-b border-slate-200 px-3 py-2.5 align-top text-slate-700">
                                    {{ $bid->durasi }} hari
                                </td>
                                <td class="min-w-[220px] whitespace-pre-line border-b border-slate-200 px-3 py-2.5 align-top text-slate-700">{{ $bid->proposal }}</td>
                                @if ($isOwner && $project->status === 'open')
                                    <td class="border-b border-slate-200 px-3 py-2.5 align-top">
                                        <form
                                            method="POST"
                                            action="{{ route('bids.winner', [$project, $bid]) }}"
                                            onsubmit="return confirm('Pilih penawaran ini sebagai pemenang?')"
                                            class="m-0"
                                        >
                                            @csrf
                                            <button type="submit"
                                                    class="whitespace-nowrap rounded-lg bg-teal-700 px-3 py-1.5 text-xs font-medium text-white shadow-sm transition hover:bg-teal-800">
                                                Pilih Pemenang
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Form Penawaran (khusus developer) --}}
    @if ($isDeveloper)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <h2 class="mb-3 text-lg font-semibold text-slate-900">Ajukan Penawaran</h2>

            @if ($project->status !== 'open' || $project->batas_lelang?->lt(today()))
                <p class="text-sm text-slate-500">Lelang sudah ditutup; penawaran tidak dapat diajukan.</p>
            @elseif ($hasBid)
                <p class="text-sm text-slate-500">Anda sudah mengajukan penawaran pada proyek ini.</p>
            @else
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                        <strong class="font-semibold">Terjadi kesalahan input:</strong>
                        <ul class="mt-1.5 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bids.store', $project) }}" class="space-y-5">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="harga" class="mb-1.5 block text-sm font-medium text-slate-700">Harga Penawaran (Rp)</label>
                            <input
                                id="harga"
                                type="number"
                                name="harga"
                                value="{{ old('harga') }}"
                                min="1"
                                placeholder="Contoh: 3500000"
                                required
                                class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                            >
                            @error('harga')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="durasi" class="mb-1.5 block text-sm font-medium text-slate-700">Durasi Pengerjaan (hari)</label>
                            <input
                                id="durasi"
                                type="number"
                                name="durasi"
                                value="{{ old('durasi') }}"
                                min="1"
                                max="3650"
                                placeholder="Contoh: 14"
                                required
                                class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                            >
                            @error('durasi')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="proposal" class="mb-1.5 block text-sm font-medium text-slate-700">Proposal Penawaran</label>
                        <textarea
                            id="proposal"
                            name="proposal"
                            rows="6"
                            maxlength="5000"
                            placeholder="Jelaskan rencana kerja, teknologi yang digunakan, dan pengalaman Anda..."
                            required
                            class="block min-h-120px w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                        >{{ old('proposal') }}</textarea>
                        @error('proposal')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button
                            type="submit"
                            class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2"
                        >
                            Kirim Penawaran
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @elseif (!$currentUser && $project->status === 'open')
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                <a href="{{ route('login') }}" class="font-medium text-teal-700 hover:text-teal-800 hover:underline">Masuk</a>
                sebagai developer untuk mengajukan penawaran pada proyek ini.
            </p>
        </div>
    @endif
@endsection