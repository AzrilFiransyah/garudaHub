@extends('layouts.app')

@section('title', 'Pasang Proyek')

@section('content')
    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-1 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">Pasang Proyek Baru</h1>
            <a href="{{ route('projects.index') }}"
               class="rounded-lg bg-slate-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700">
                Kembali
            </a>
        </div>
        <p class="mb-6 text-sm text-slate-500">
            Isi detail proyek yang ingin dilelang kepada developer Garuda-Hub.
        </p>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                <strong class="font-semibold">Terjadi kesalahan input:</strong>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('projects.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="judul" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Proyek</label>
                <input
                    id="judul"
                    type="text"
                    name="judul"
                    value="{{ old('judul') }}"
                    maxlength="200"
                    placeholder="Contoh: Sistem Informasi Manajemen UMKM"
                    required
                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                >
                @error('judul')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kategori_id" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori Proyek</label>
                <select
                    id="kategori_id"
                    name="kategori_id"
                    required
                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategories as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                            {{ $kategori->jenis_proyek }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi Proyek</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="6"
                    maxlength="5000"
                    placeholder="Jelaskan kebutuhan, fitur utama, dan ekspektasi proyek..."
                    required
                    class="block min-h-120px w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="budget_min" class="mb-1.5 block text-sm font-medium text-slate-700">Budget Minimum (Rp)</label>
                    <input
                        id="budget_min"
                        type="number"
                        name="budget_min"
                        value="{{ old('budget_min', 0) }}"
                        min="0"
                        required
                        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                    >
                    @error('budget_min')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="budget_max" class="mb-1.5 block text-sm font-medium text-slate-700">Budget Maksimum (Rp)</label>
                    <input
                        id="budget_max"
                        type="number"
                        name="budget_max"
                        value="{{ old('budget_max') }}"
                        min="0"
                        required
                        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                    >
                    @error('budget_max')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="batas_lelang" class="mb-1.5 block text-sm font-medium text-slate-700">Batas Lelang</label>
                    <input
                        id="batas_lelang"
                        type="date"
                        name="batas_lelang"
                        value="{{ old('batas_lelang') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20"
                    >
                    @error('batas_lelang')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5 pt-2">
                <button
                    type="submit"
                    class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2"
                >
                    Pasang Proyek
                </button>
                <a href="{{ route('projects.index') }}"
                   class="rounded-lg bg-slate-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection