<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akademik App')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f4f6f9;
            --surface: #ffffff;
            --border: #dce2ea;
            --text: #1e293b;
            --muted: #64748b;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --danger: #dc2626;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --warn-bg: #fffbeb;
            --warn-text: #92400e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        .app-shell {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: #0f172a;
            color: #e2e8f0;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .sidebar-brand {
            font-weight: 700;
            font-size: 1.05rem;
            padding: 8px 10px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 8px;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 6px;
            display: block;
            font-size: 0.94rem;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .sidebar a[aria-current="page"] {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
        }
        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 0.85rem;
        }
        .main-content {
            padding: 28px 32px;
            max-width: 1120px;
            width: 100%;
        }
        h1 { margin-top: 0; font-size: 1.6rem; }
        h2 { font-size: 1.2rem; margin-top: 0; }
        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 0.94rem;
        }
        .alert.success { background: var(--success-bg); color: var(--success-text); border: 1px solid #a7f3d0; }
        .alert.warning { background: var(--warn-bg); color: var(--warn-text); border: 1px solid #fde68a; }
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }
        label {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        input, select {
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font: inherit;
            background: #fff;
        }
        button, .btn, .button {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font: inherit;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
        }
        button:hover, .btn:hover, .button:hover { background: var(--primary-hover); }
        button:disabled { opacity: 0.5; cursor: not-allowed; }
        button.secondary, .button.secondary { background: #e2e8f0; color: var(--text); }
        button.secondary:hover, .button.secondary:hover { background: #cbd5e1; }
        button.danger { background: var(--danger); color: #fff; }
        .toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 14px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--border); font-size: 0.92rem; }
        th { background: #f8fafc; font-weight: 600; }
        td.actions { white-space: nowrap; }
        .error { color: var(--danger); font-size: 0.84rem; min-height: 1.1em; }
        .page-heading { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 14px; }
        .avatar { width: 120px; height: 120px; border-radius: 999px; object-fit: cover; border: 2px solid var(--border); margin-bottom: 14px; display: block; }
        dl { display: grid; grid-template-columns: 160px 1fr; gap: 8px 16px; }
        dt { font-weight: 600; color: var(--muted); }
        dd { margin: 0; }
        ul.attachments { list-style: none; padding: 0; margin: 14px 0 0; display: grid; gap: 10px; }
        ul.attachments li { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 10px 12px; border: 1px solid var(--border); border-radius: 6px; }
        ul.attachments li form { margin: 0; }
        @media (max-width: 768px) {
            .app-shell { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@auth
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main-content">
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert warning" role="alert">{{ session('warning') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@else
<main class="main-content" style="margin: 40px auto; max-width: 440px;">
    @yield('content')
</main>
@endauth

@stack('scripts')
</body>
</html>
