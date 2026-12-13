<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Training Institute'))</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; line-height: 1.5; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .navbar { background: #1e293b; color: #fff; padding: 0.875rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-weight: 700; font-size: 1.125rem; color: #fff; text-decoration: none; }
        .navbar-links { display: flex; align-items: center; gap: 1rem; }
        .navbar-links a, .navbar-user { color: #e2e8f0; font-size: 0.925rem; }
        .navbar-links a:hover { color: #fff; text-decoration: none; }
        .container { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 1rem; flex-wrap: wrap; }
        h1 { margin: 0; font-size: 1.5rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; border: 1px solid transparent; cursor: pointer; text-decoration: none; }
        .btn:hover { text-decoration: none; }
        .btn:disabled { opacity: 0.65; cursor: not-allowed; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-secondary:hover { background: #cbd5e1; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border-color: #94a3b8; color: #e2e8f0; }
        .btn-outline:hover { background: rgba(255,255,255,0.1); }
        .btn-sm { padding: 0.25rem 0.625rem; font-size: 0.8rem; }
        .alert { padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; font-size: 0.925rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 500; margin-bottom: 0.375rem; font-size: 0.9rem; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], input[type="search"], select, textarea {
            width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.375rem; font-size: 0.95rem; font-family: inherit;
        }
        .search-bar { margin-bottom: 1rem; max-width: 360px; }
        table { width: 100%; border-collapse: collapse; margin-top: 0.5rem; }
        th, td { text-align: left; padding: 0.75rem 0.625rem; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; }
        th { background: #f1f5f9; font-weight: 600; color: #334155; }
        .actions { display: flex; gap: 0.5rem; align-items: center; }
        .badge { display: inline-block; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #f1f5f9; color: #475569; }
        .badge-admin { background: #fef3c7; color: #92400e; }
        .empty-state { text-align: center; padding: 1.5rem 1rem; color: #64748b; }
        .empty-state h3 { margin: 0 0 0.25rem; color: #334155; font-size: 1rem; }
        .empty-state p { margin: 0; font-size: 0.9rem; }
        .detail-label { font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 0.75rem; }
        .detail-value { font-size: 1rem; font-weight: 600; color: #0f172a; margin-bottom: 0.75rem; }
        .modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); align-items: center; justify-content: center; padding: 1rem; z-index: 1000; }
        .modal.open { display: flex; }
        .modal-dialog { background: #fff; border-radius: 0.5rem; width: 100%; max-width: 440px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); overflow: hidden; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem; border-bottom: 1px solid #e2e8f0; }
        .modal-header h2 { margin: 0; font-size: 1.125rem; }
        .modal-close { background: none; border: none; font-size: 1.5rem; line-height: 1; color: #64748b; cursor: pointer; padding: 0; }
        .modal-close:hover { color: #0f172a; }
        .modal-body { padding: 1.25rem; }
    </style>
</head>
<body>
    <x-navbar />

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
