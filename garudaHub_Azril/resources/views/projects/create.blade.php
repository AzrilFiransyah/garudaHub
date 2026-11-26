@extends('layouts.app')

@section('title', 'Pasang Proyek')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h1 style="margin: 0;">Pasang Proyek Baru</h1>
            <a href="{{ route('projects.index') }}" class="btn btn-sec">Kembali</a>
        </div>
        <p class="muted" style="margin-top: 0;">
            Isi detail proyek yang ingin dilelang kepada developer Garuda-Hub.
        </p>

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

        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            <div>
                <label for="judul">Judul Proyek</label>
                <input
                    id="judul"
                    type="text"
                    name="judul"
                    value="{{ old('judul') }}"
                    maxlength="200"
                    placeholder="Contoh: Sistem Informasi Manajemen UMKM"
                    required
                >
                @error('judul')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="kategori_id">Kategori Proyek</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategories as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                            {{ $kategori->jenis_proyek }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="deskripsi">Deskripsi Proyek</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    maxlength="5000"
                    placeholder="Jelaskan kebutuhan, fitur utama, dan ekspektasi proyek..."
                    required
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div>
                    <label for="budget_min">Budget Minimum (Rp)</label>
                    <input
                        id="budget_min"
                        type="number"
                        name="budget_min"
                        value="{{ old('budget_min', 0) }}"
                        min="0"
                        required
                    >
                    @error('budget_min')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="budget_max">Budget Maksimum (Rp)</label>
                    <input
                        id="budget_max"
                        type="number"
                        name="budget_max"
                        value="{{ old('budget_max') }}"
                        min="0"
                        required
                    >
                    @error('budget_max')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="batas_lelang">Batas Lelang</label>
                    <input
                        id="batas_lelang"
                        type="date"
                        name="batas_lelang"
                        value="{{ old('batas_lelang') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                    @error('batas_lelang')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit">Pasang Proyek</button>
                <a href="{{ route('projects.index') }}" class="btn btn-sec">Batal</a>
            </div>
        </form>
    </div>
@endsection
