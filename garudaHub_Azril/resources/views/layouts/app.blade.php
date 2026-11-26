<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Garuda-Hub') - Platform Lelang Proyek IT</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, 'Segoe UI', Arial, sans-serif;
            background: #f4f6f8;
            color: #1f2933;
            line-height: 1.6;
        }
        a { color: #7a1020; text-decoration: none; }
        a:hover { text-decoration: underline; }
        header {
            background: #7a1020;
            color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }
        header .nav-inner {
            max-width: 1040px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }
        header a { color: #fff; }
        header .brand {
            font-weight: 700;
            font-size: 1.25rem;
            margin-right: auto;
            letter-spacing: -0.02em;
        }
        header .nav-link {
            font-size: 0.95rem;
            padding: 6px 12px;
            border-radius: 6px;
            transition: background 0.15s;
        }
        header .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            text-decoration: none;
        }
        header .nav-cta {
            background: #fff;
            color: #7a1020;
            font-weight: 600;
        }
        header .nav-cta:hover {
            background: #f8e8ea;
        }
        main {
            max-width: 1040px;
            margin: 24px auto;
            padding: 0 20px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
            border: 1px solid #e5e7eb;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 18px;
        }
        .card-grid .card {
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .card-grid .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
        }
        h1 { font-size: 1.5rem; margin: 0 0 12px; color: #111827; }
        h2 { font-size: 1.15rem; margin: 0 0 8px; color: #111827; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; font-size: 0.92rem; }
        input, select, textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font: inherit;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #7a1020;
            box-shadow: 0 0 0 3px rgba(122, 16, 32, 0.12);
        }
        textarea { min-height: 120px; resize: vertical; }
        .btn, button {
            display: inline-block;
            background: #7a1020;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 9px 18px;
            font: inherit;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover, button:hover { opacity: 0.92; text-decoration: none; }
        .btn-sec { background: #4b5563; }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-open { background: #dcfce7; color: #166534; }
        .badge-closed { background: #e5e7eb; color: #374151; }
        .badge-win { background: #fef3c7; color: #92400e; }
        .badge-cat { background: #fce7f3; color: #9d174d; }
        .flash {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-weight: 500;
        }
        .flash-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .error-text { color: #b91c1c; font-size: 0.85rem; margin-top: 4px; }
        .muted { color: #6b7280; font-size: 0.88rem; }
        .row { display: flex; gap: 14px; flex-wrap: wrap; }
        .row > * { flex: 1; min-width: 180px; }
        .search-bar { display: flex; gap: 10px; }
        .search-bar input { flex: 1; }
        .search-bar button { flex: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        th { background: #f9fafb; font-weight: 600; font-size: 0.9rem; }
        .winner-row { background: #fffbeb; }
        footer { text-align: center; color: #6b7280; font-size: 0.85rem; margin: 36px 0 24px; }
    </style>
</head>
<body>
    <header>
        <div class="nav-inner">
            <a class="brand" href="{{ route('projects.index') }}">Garuda-Hub</a>
            <a class="nav-link" href="{{ route('projects.index') }}">Daftar Proyek</a>

            @auth
                <a class="nav-link nav-cta" href="{{ route('projects.create') }}">+ Pasang Proyek</a>
                <span class="nav-link" style="opacity: 0.9;">
                    {{ auth()->user()->nama }}
                    @if (auth()->user()->role)
                        ({{ ucfirst(auth()->user()->role->nama_role) }})
                    @endif
                </span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: rgba(255, 255, 255, 0.16); padding: 6px 12px;">
                        Keluar
                    </button>
                </form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                <a class="nav-link nav-cta" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Garuda-Hub &mdash; Platform Lelang Proyek IT Mahasiswa
    </footer>
</body>
</html>
