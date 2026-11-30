@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Panel Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola pengguna dan proyek yang terdaftar di Garuda-Hub.</p>
    </div>

    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-slate-900">Kelola User ({{ $users->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <th class="px-3 py-2.5">ID</th>
                        <th class="px-3 py-2.5">Nama</th>
                        <th class="px-3 py-2.5">Email</th>
                        <th class="px-3 py-2.5">Peran</th>
                        <th class="px-3 py-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        @php
                            $isSelf = $user->id === auth()->id();
                            $isPrimaryAdmin = $user->isPrimaryAdmin();
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-3 text-slate-500">{{ $user->id }}</td>
                            <td class="px-3 py-3 font-medium text-slate-900">
                                {{ $user->nama }}
                                @if ($isPrimaryAdmin)
                                    <span class="ml-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Admin Utama</span>
                                @endif
                                @if ($isSelf)
                                    <span class="ml-1 text-xs font-normal text-slate-500">(akun Anda)</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-3 py-3">
                                <span class="inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold capitalize text-slate-700">
                                    {{ $user->role?->nama_role ?? '-' }}
                                </span>
                            </td>
                            <td class="px-3 py-3">
                                @if ($isSelf)
                                    <span class="text-xs text-slate-400">-</span>
                                @elseif ($isPrimaryAdmin)
                                    <span class="text-xs font-medium text-slate-400">Dilindungi</span>
                                @else
                                    <div class="flex flex-wrap items-center gap-2">
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="m-0 inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role_id" class="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs text-slate-800 focus:border-teal-500 focus:outline-none">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>
                                                        {{ ucfirst($role->nama_role) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-md bg-slate-700 px-2.5 py-1 text-xs font-medium text-white hover:bg-slate-800">
                                                Ubah
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus user ini beserta semua proyek dan penawarannya?')"
                                            class="m-0"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-rose-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-rose-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-slate-900">Kelola Proyek ({{ $projects->count() }})</h2>
        @if ($projects->isEmpty())
            <p class="text-sm text-slate-500">Belum ada proyek.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                            <th class="px-3 py-2.5">Judul Proyek</th>
                            <th class="px-3 py-2.5">Kategori</th>
                            <th class="px-3 py-2.5">Klien</th>
                            <th class="px-3 py-2.5">Status</th>
                            <th class="px-3 py-2.5">Penawaran</th>
                            <th class="px-3 py-2.5">Aksi</th>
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
                                <td class="px-3 py-3 text-slate-600">{{ $project->client?->nama ?? '-' }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $project->status }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-slate-600">{{ $project->bids_count }} bid</td>
                                <td class="px-3 py-3">
                                    <form
                                        method="POST"
                                        action="{{ route('admin.projects.destroy', $project) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus proyek ini beserta semua penawarannya?')"
                                        class="m-0"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-rose-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-rose-700">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
