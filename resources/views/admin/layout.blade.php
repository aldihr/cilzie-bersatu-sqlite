<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10100e">
    <title>@yield('title', 'Admin') — CILZIE BERSATU</title>
    <style>
        :root { color-scheme: dark; --bg:#10100e; --panel:#181815; --line:#343229; --text:#fffefa; --muted:#aaa9a1; --gold:#d7b76a; --gold-light:#e9cb7d; --danger:#ffb4a9; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; background:var(--bg); color:var(--text); font-family:Arial,sans-serif; }
        a { color:inherit; text-decoration:none; }
        a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible,select:focus-visible { outline:2px solid var(--gold-light); outline-offset:3px; }
        .admin-header { border-bottom:1px solid var(--line); background:#141411; }
        .admin-header-inner { width:min(1240px,calc(100% - 40px)); min-height:76px; margin:auto; display:flex; align-items:center; justify-content:space-between; gap:24px; }
        .admin-brand { color:var(--gold-light); font-size:12px; font-weight:700; letter-spacing:.16em; white-space:nowrap; }
        .admin-nav { display:flex; align-items:center; gap:20px; }
        .admin-nav a,.admin-user { color:#d4d2c9; font-size:13px; }
        .admin-nav a:hover { color:var(--gold-light); }
        .admin-header form { margin:0; }
        .admin-main { width:min(1100px,calc(100% - 40px)); margin:48px auto 80px; }
        h1 { margin:0 0 10px; font-size:clamp(28px,4vw,40px); letter-spacing:-.04em; }
        h2 { font-size:19px; }
        p { color:var(--muted); line-height:1.65; }
        .page-heading { display:flex; align-items:center; justify-content:space-between; gap:20px; margin-bottom:28px; }
        .page-heading p { margin:5px 0 0; }
        .button { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border:1px solid var(--gold); background:var(--gold); color:#17150f; font-size:13px; font-weight:700; cursor:pointer; }
        .button:hover { background:var(--gold-light); }
        .button-outline { background:transparent; color:var(--gold-light); }
        .button-danger { border-color:#85524b; background:transparent; color:var(--danger); }
        .button-small { min-height:34px; padding:0 11px; font-size:12px; }
        .panel { border:1px solid var(--line); background:var(--panel); }
        .flash { margin-bottom:22px; padding:14px 16px; border:1px solid #64603f; background:#222015; color:var(--gold-light); font-size:14px; }
        .errors { margin-bottom:22px; padding:14px 16px; border:1px solid #85524b; background:#251a18; color:var(--danger); }
        .errors ul { margin:8px 0 0; padding-left:20px; }
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin:28px 0; }
        .stat { padding:20px; border:1px solid var(--line); background:var(--panel); }
        .stat span { display:block; color:var(--muted); font-size:12px; }
        .stat strong { display:block; margin-top:10px; color:var(--gold-light); font-size:30px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; text-align:left; }
        th,td { padding:14px 16px; border-bottom:1px solid var(--line); vertical-align:middle; font-size:13px; }
        th { color:var(--muted); font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; }
        tr:last-child td { border-bottom:0; }
        .table-title { font-weight:700; }
        .muted { color:var(--muted); }
        .badge { display:inline-block; padding:5px 8px; border:1px solid #5d5131; color:var(--gold-light); font-size:10px; letter-spacing:.07em; text-transform:uppercase; }
        .badge-draft { border-color:#55534c; color:#c3c1b8; }
        .actions { display:flex; align-items:center; gap:8px; }
        .actions form { margin:0; }
        .empty { padding:28px; border:1px dashed #4a473b; color:var(--muted); text-align:center; }
        .form-panel { max-width:850px; padding:24px; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .field { margin-bottom:18px; }
        .field label { display:block; margin-bottom:8px; color:#e5e2d9; font-size:13px; font-weight:600; }
        .field input,.field textarea,.field select { width:100%; min-height:43px; padding:10px 12px; border:1px solid #4a473e; border-radius:0; background:#10100e; color:var(--text); font:inherit; }
        .field textarea { min-height:220px; resize:vertical; line-height:1.6; }
        .field input[type=file] { padding:8px; }
        .hint { display:block; margin-top:6px; color:#8f8d84; font-size:11px; line-height:1.5; }
        .field-error { margin:7px 0 0; color:var(--danger); font-size:12px; }
        .current-image { display:block; max-width:260px; max-height:180px; margin-top:12px; object-fit:cover; }
        .form-actions { display:flex; align-items:center; gap:12px; margin-top:8px; }
        .pagination { margin-top:22px; }
        .pagination nav { display:flex; justify-content:space-between; align-items:center; gap:15px; }
        .pagination a,.pagination span { color:var(--gold-light); font-size:13px; }
        @media(max-width:760px) { .admin-header-inner { flex-wrap:wrap; justify-content:flex-start; gap:14px 24px; padding:15px 0; }.admin-nav { order:3; width:100%; gap:16px; overflow-x:auto; padding-bottom:2px; }.admin-user { margin-left:auto; }.admin-main { margin-top:32px; }.stats { gap:9px; }.stat { padding:14px; }.stat strong { font-size:25px; }.form-grid { grid-template-columns:1fr; gap:0; } }
        @media(max-width:480px) { .page-heading { align-items:flex-start; flex-direction:column; }.stats { grid-template-columns:1fr; }.admin-header-inner,.admin-main { width:calc(100% - 32px); }.form-panel { padding:17px; }.form-actions { align-items:stretch; flex-direction:column; }.form-actions .button { width:100%; } }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="admin-header-inner">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">CILZIE BERSATU · ADMIN</a>
            <nav class="admin-nav" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.berita.index') }}">Berita</a>
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                <a href="{{ route('admin.tags.index') }}">Tag</a>
                <a href="{{ route('admin.berita.create') }}">Tambah Berita</a>
            </nav>
            <span class="admin-user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="button button-outline button-small" type="submit">Keluar</button>
            </form>
        </div>
    </header>
    <main class="admin-main">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="errors" role="alert">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
