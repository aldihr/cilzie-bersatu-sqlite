<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10100e">
    <meta name="description" content="Berita dan cerita terbaru dari komunitas CILZIE BERSATU.">
    <title>@yield('title', 'Berita') — CILZIE BERSATU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .public-news-header { border-bottom:1px solid #ffffff17; background:#10100e; }
        .public-news-header-inner { width:min(1160px,calc(100% - 40px)); min-height:82px; margin:auto; display:flex; align-items:center; justify-content:space-between; gap:24px; }
        .public-news-logo { width:auto; height:40px; max-width:125px; object-fit:contain; }
        .public-news-nav { display:flex; gap:24px; align-items:center; font-size:13px; }
        .public-news-nav a { color:#e2e0d8; }
        .public-news-nav a:hover { color:#e9cb7d; }
        .news-page { min-height:70vh; padding:72px 0 90px; background:#10100e; color:#fffefa; }
        .news-page-inner { width:min(1160px,calc(100% - 40px)); margin:auto; }
        .news-kicker { margin:0 0 12px; color:#d7b76a; font-size:11px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
        .news-page h1 { margin:0; font:700 clamp(36px,6vw,58px)/1.05 'Manrope',Arial,sans-serif; letter-spacing:-.05em; }
        .news-lede { max-width:600px; margin:16px 0 36px; color:#aaa9a1; font-size:14px; line-height:1.8; }
        .news-archive-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:24px; }
        .archive-card { min-width:0; border:1px solid #343229; background:#181815; }
        .archive-image { position:relative; display:block; height:220px; overflow:hidden; background:radial-gradient(ellipse at 70% 25%,#62512b,transparent 42%),#28271f; }
        .archive-image img { width:100%; height:100%; object-fit:cover; }
        .archive-image-placeholder { width:100%; height:100%; background:linear-gradient(135deg,transparent 49.7%,#d7b76a2b 50%,transparent 50.5%),radial-gradient(ellipse at 70% 30%,#62512b,transparent 42%),#28271f; }
        .archive-card-content { padding:20px; }
        .archive-meta { display:flex; gap:9px; color:#aaa9a1; font-size:11px; }
        .archive-category { margin:0 0 10px; color:#e9cb7d; font-size:10px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; }
        .archive-card h2 { margin:12px 0 10px; font:600 19px/1.4 'Manrope',Arial,sans-serif; }
        .archive-card p { color:#aaa9a1; font-size:13px; line-height:1.7; }
        .read-link { display:inline-block; margin-top:8px; color:#e9cb7d; font-size:12px; font-weight:700; }
        .article-shell { max-width:850px; margin:0 auto; }
        .article-back { display:inline-block; margin-bottom:32px; color:#e9cb7d; font-size:13px; }
        .article-meta { display:flex; flex-wrap:wrap; gap:10px; margin:18px 0; color:#aaa9a1; font-size:12px; }
        .article-summary { color:#d0cec5; font-size:18px; line-height:1.7; }
        .article-cover { width:100%; max-height:520px; margin:30px 0; object-fit:cover; }
        .article-body { color:#e0ded6; font-size:16px; line-height:1.9; overflow-wrap:anywhere; }
        .article-body p { margin:0 0 1.25em; }
        .news-empty { grid-column:1/-1; padding:28px; border:1px dashed #4a473b; color:#aaa9a1; }
        .news-pagination { margin-top:34px; }
        @media(max-width:760px) { .public-news-header-inner { min-height:70px; }.public-news-logo { height:34px; max-width:105px; }.public-news-nav { gap:15px; font-size:12px; }.news-page { padding:52px 0 70px; }.news-archive-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }.archive-image { height:180px; }.archive-card-content { padding:15px; }.archive-card h2 { font-size:16px; } }
        @media(max-width:520px) { .public-news-header-inner,.news-page-inner { width:calc(100% - 32px); }.public-news-nav a:first-child { display:none; }.news-archive-grid { grid-template-columns:1fr; }.archive-image { height:215px; }.article-summary { font-size:16px; }.article-body { font-size:15px; } }
    </style>
</head>
<body>
    <header class="public-news-header">
        <div class="public-news-header-inner">
            <a href="{{ route('home') }}" aria-label="Kembali ke beranda CILZIE"><img class="public-news-logo" src="{{ asset('images/cilzie-logo.png') }}" alt="Logo CILZIE"></a>
            <nav class="public-news-nav" aria-label="Navigasi utama"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('berita.index') }}">Berita</a><a href="{{ route('home') }}#kontak">Kontak</a></nav>
        </div>
    </header>
    @yield('content')
    <footer class="site-footer">
        <div class="container footer-top"><a class="brand footer-brand" href="{{ route('home') }}" aria-label="CILZIE BERSATU, ke beranda"><img class="brand-logo" src="{{ asset('images/cilzie-logo.png') }}" alt="Logo CILZIE"></a><p>Bersama, Berkarya, Berdampak.</p><a class="back-top" href="{{ route('home') }}">Kembali ke beranda <span aria-hidden="true">↑</span></a></div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} CILZIE BERSATU</span><span>Komunitas untuk tumbuh dan berdampak bersama.</span></div>
    </footer>
</body>
</html>
