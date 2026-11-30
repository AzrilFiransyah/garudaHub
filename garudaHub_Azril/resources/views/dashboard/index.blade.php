@extends('layouts.app')

@section('title', $role === 'client' ? 'Proyek Saya' : 'Penawaran Saya')

@section('content')
    @if ($role === 'client')
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Proyek Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau semua proyek yang Anda pasang dan pilih developer pemenang.</p>
            </div>
            <a href="{{ route('projects.create') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700">
                + Pasang Proyek
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($projects->isEmpty())
                <p class="text-sm text-slate-500">Anda belum memasang proyek.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <th class="px-3 py-2.5">Judul Proyek</th>
                                <th class="px-3 py-2.5">Kategori</th>
                                <th class="px-3 py-2.5">Budget</th>
                                <th class="px-3 py-2.5">Batas Lelang</th>
                                <th class="px-3 py-2.5">Status</th>
                                <th class="px-3 py-2.5">Penawaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($projects as $project)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 py-3 font-medium">
                                        <a href="{{ route('projects.show', $project) }}" class="text-teal-700 hover:underline">
                                            {{ $project->judul }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $project->kategori?->jenis_proyek ?? '-' }}</td>
                                    <td class="px-3 py-3 text-slate-700">
                                        Rp {{ number_format($project->budget_min, 0, ',', '.') }} &ndash;
                                        Rp {{ number_format($project->budget_max, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $project->batas_lelang?->format('d M Y') ?? '-' }}</td>
                                    <td class="px-3 py-3">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $project->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $project->bids_count }} bid</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Penawaran Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau status penawaran yang telah Anda ajukan pada berbagai proyek.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                Cari Proyek
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($bids->isEmpty())
                <p class="text-sm text-slate-500">Anda belum mengajukan penawaran pada proyek mana pun.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <th class="px-3 py-2.5">Proyek</th>
                                <th class="px-3 py-2.5">Klien</th>
                                <th class="px-3 py-2.5">Harga Penawaran</th>
                                <th class="px-3 py-2.5">Durasi</th>
                                <th class="px-3 py-2.5">Batas Lelang</th>
                                <th class="px-3 py-2.5">Status Proyek</th>
                                <th class="px-3 py-2.5">Hasil</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($bids as $bid)
                                <tr class="{{ $bid->is_winner ? 'bg-amber-50/70' : 'hover:bg-slate-50' }}">
                                    <td class="px-3 py-3 font-medium">
                                        @if ($bid->project)
                                            <a href="{{ route('projects.show', $bid->project) }}" class="text-teal-700 hover:underline">
                                                {{ $bid->project->judul }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $bid->project?->client?->nama ?? '-' }}</td>
                                    <td class="px-3 py-3 font-medium text-slate-800">Rp {{ number_format($bid->harga, 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-slate-600">{{ $bid->durasi }} hari</td>
                                    <td class="px-3 py-3 text-slate-600">{{ $bid->project?->batas_lelang?->format('d M Y') ?? '-' }}</td>
                                    <td class="px-3 py-3">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $bid->project?->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $bid->project?->status ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        @if ($bid->is_winner)
                                            <span class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                                Pemenang
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
@endsection
