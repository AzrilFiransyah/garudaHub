<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Garuda-Hub') - Platform Lelang Proyek IT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-100 text-slate-800 antialiased">
    <header class="bg-slate-800 text-white shadow-sm">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-2 px-5 py-3.5 sm:gap-3">
            <a class="mr-auto text-xl font-bold tracking-tight text-white" href="{{ route('projects.index') }}">
                Garuda-Hub
            </a>

            <a class="rounded-md px-3 py-1.5 text-sm text-slate-100 hover:bg-white/10" href="{{ route('projects.index') }}">
                Daftar Proyek
            </a>
            <!-- NIM: 252410102047 -->
            <!-- Nama: Azril Firansyah Hillabi -->
            @auth
                @php
                    $navRole = auth()->user()->role?->nama_role;
                @endphp

                @if ($navRole === 'admin')
                    <a class="rounded-md bg-teal-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-teal-500" href="{{ route('admin.index') }}">
                        Admin
                    </a>
                @else
                    <a class="rounded-md px-3 py-1.5 text-sm text-slate-100 hover:bg-white/10" href="{{ route('dashboard') }}">
                        Dasbor
                    </a>
                    @if ($navRole === 'client')
                        <a class="rounded-md bg-teal-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-teal-500" href="{{ route('projects.create') }}">
                            + Pasang Proyek
                        </a>
                    @endif
                @endif

                <span class="px-3 py-1.5 text-sm text-slate-300">
                    {{ auth()->user()->nama }}
                    @if ($navRole)
                        ({{ ucfirst($navRole) }})
                    @endif
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0 inline">
                    @csrf
                    <button type="submit" class="rounded-md bg-white/10 px-3 py-1.5 text-sm text-white transition hover:bg-white/20">
                        Keluar
                    </button>
                </form>
            @else
                <a class="rounded-md px-3 py-1.5 text-sm text-slate-100 hover:bg-white/10" href="{{ route('login') }}">Masuk</a>
                <a class="rounded-md bg-teal-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-teal-500" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-5 py-6">
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} Garuda-Hub &mdash; Platform Lelang Proyek IT Mahasiswa
    </footer>
</body>
</html>