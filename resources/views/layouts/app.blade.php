<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute') · Training Institute</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: #172033; background: #f4f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        a { color: #2457c5; }
        .topbar { background: #14213d; color: white; }
        .nav, main { width: min(100% - 2rem, 1100px); margin: 0 auto; }
        .nav { min-height: 64px; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .brand { color: white; font-weight: 700; text-decoration: none; }
        .nav-links { display: flex; flex-wrap: wrap; gap: 1rem; }
        .nav-links a { color: #e8eefc; text-decoration: none; }
        main { padding: 2rem 0 3rem; }
        h1 { margin-top: 0; }
        .panel, .card { background: white; border: 1px solid #dce3ee; border-radius: 12px; padding: 1.25rem; }
        .panel { margin-bottom: 1rem; }
        .muted { color: #5b667a; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
        .button { display: inline-block; border: 0; border-radius: 8px; padding: .65rem 1rem; background: #2457c5; color: white; font: inherit; text-decoration: none; cursor: pointer; }
        .button.secondary { background: #e9eef8; color: #172033; }
        .button.danger { background: #b42318; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: .8rem; border-bottom: 1px solid #e3e8f0; text-align: left; vertical-align: top; }
        th { background: #f8faff; white-space: nowrap; }
        form .field { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: .35rem; }
        input, textarea, select { width: 100%; max-width: 640px; padding: .65rem .75rem; border: 1px solid #aeb9ca; border-radius: 7px; font: inherit; background: white; }
        input[type="checkbox"] { width: auto; }
        textarea { min-height: 110px; resize: vertical; }
        .error { color: #b42318; margin: .35rem 0 0; }
        .notice { padding: .85rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .notice.success { background: #e9f7ef; color: #17663a; }
        .notice.errors { background: #fff0ef; color: #8f1d14; }
        .notice ul { margin-bottom: 0; }
        .pagination { display: flex; flex-wrap: wrap; gap: .5rem; list-style: none; padding: 1rem 0 0; }
        .pagination a, .pagination span { display: inline-block; padding: .4rem .7rem; border: 1px solid #dce3ee; border-radius: 6px; background: white; text-decoration: none; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1rem; }
        @media (max-width: 600px) {
            .nav { align-items: flex-start; flex-direction: column; padding: 1rem 0; }
            main { padding-top: 1.25rem; }
            .table-wrap table { min-width: 650px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Main navigation">
            <a class="brand" href="{{ route('home') }}">Training Institute</a>
            @include('components.navbar')
        </nav>
    </header>
    <main>
        @if (session('success'))
            <div class="notice success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
