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

    {{-- Rating Developer --}}
    @if ($winningBid)
        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <h2 class="mb-4 text-lg font-semibold text-slate-900">
                Rating Developer
            </h2>

            <div class="mb-5 rounded-lg bg-slate-50 p-4">
                <p class="font-semibold text-slate-800">
                    {{ $winningBid->developer?->nama ?? 'Developer' }}
                </p>

                <div class="mt-2 flex items-center gap-2">
                    <span class="text-xl font-bold text-amber-500">
                        {{ number_format($averageRating, 1) }}
                    </span>

                    <span class="text-amber-500">
                        @for ($i = 1; $i <= 5; $i++)
                            {{ $i <= round($averageRating) ? '★' : '☆' }}
                        @endfor
                    </span>

                    <span class="text-sm text-slate-500">
                        ({{ $totalRatings }} ulasan)
                    </span>
                </div>
            </div>

            {{-- Form hanya untuk client pemilik proyek --}}
            @if ($isOwner && $project->status === 'closed')
                <h3 class="mb-3 font-semibold text-slate-800">
                    {{ $existingRating ? 'Perbarui Rating' : 'Berikan Rating' }}
                </h3>

                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('projects.ratings.store', $project) }}"
                    class="space-y-4"
                >
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Pilih Rating
                        </label>

                        <div class="flex flex-wrap gap-3">
                            @for ($star = 1; $star <= 5; $star++)
                                <label class="cursor-pointer">
                                    <input
                                        type="radio"
                                        name="rating"
                                        value="{{ $star }}"
                                        class="peer sr-only"
                                        @checked((int) old('rating', $existingRating?->rating) === $star)
                                        required
                                    >

                                    <span class="inline-flex rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 transition peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-checked:text-amber-700">
                                        {{ $star }} ★
                                    </span>
                                </label>
                            @endfor
                        </div>

                        @error('rating')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="review" class="mb-1 block text-sm font-medium text-slate-700">
                            Ulasan (Opsional)
                        </label>

                        <textarea
                            id="review"
                            name="review"
                            rows="4"
                            maxlength="1000"
                            placeholder="Bagikan pengalaman bekerja dengan developer ini..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                        >{{ old('review', $existingRating?->review) }}</textarea>

                        @error('review')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-teal-800"
                    >
                        {{ $existingRating ? 'Perbarui Rating' : 'Kirim Rating' }}
                    </button>
                </form>
            @endif

            {{-- Daftar ulasan --}}
            <div class="mt-6 border-t border-slate-200 pt-5">
                <h3 class="mb-3 font-semibold text-slate-800">
                    Ulasan Pengguna
                </h3>

                @forelse ($developerReviews as $review)
                    <div class="border-b border-slate-100 py-3 last:border-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-sm text-slate-800">
                                {{ $review->client?->nama ?? 'Pengguna' }}
                            </strong>

                            <span class="text-amber-500">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </span>
                        </div>

                        @if ($review->review)
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-600">
                                {{ $review->review }}
                            </p>
                        @endif

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $review->created_at->format('d M Y') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">
                        Belum ada ulasan untuk developer ini.
                    </p>
                @endforelse
            </div>
        </div>
    @endif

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