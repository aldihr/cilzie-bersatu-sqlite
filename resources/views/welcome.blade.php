<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10100e">
    <meta name="description" content="CILZIE BERSATU adalah komunitas yang bergerak bersama untuk berkarya, berbagi, dan menghadirkan dampak positif.">
    <title>CILZIE BERSATU &#5212; Bersama, Berkarya, Berdampak</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|manrope:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="#beranda" aria-label="CILZIE BERSATU, ke beranda">
                <img class="brand-logo" src="{{ asset('images/cilzie-logo.png') }}" alt="Logo CILZIE">
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#berita">Berita</a>
                <a href="#kegiatan">Kegiatan</a>
                <a href="#galeri">Galeri</a>
                <a href="#kontak">Kontak</a>
            </nav>
            <a class="header-cta" href="#kegiatan">Gabung bergerak <span aria-hidden="true">&#8599;</span></a>
        </div>
    </header>

    <main id="konten">
        <section class="hero" id="beranda" aria-labelledby="hero-title">
            <div class="hero-glow" aria-hidden="true"></div>
            <div class="container hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-line"></span> Ruang tumbuh untuk semua</p>
                    <h1 id="hero-title">CILZIE<br><span>BERSATU</span></h1>
                    <p class="hero-slogan">Bersama, Berkarya, Berdampak</p>
                    <p class="hero-description">Sebuah komunitas untuk saling menguatkan, mengembangkan potensi, dan menghadirkan perubahan positif bagi lingkungan sekitar.</p>
                    <div class="hero-actions">
                        <a class="button button-gold" href="#kegiatan">Jelajahi Kegiatan <span aria-hidden="true">&#8594;</span></a>
                        <a class="text-link" href="#tentang">Kenali komunitas kami <span aria-hidden="true">&#8595;</span></a>
                    </div>
                </div>
                <div class="hero-art hero-slider" data-hero-slider role="region" aria-roledescription="carousel" aria-label="Foto kegiatan CILZIE">
                    <div class="hero-slides" aria-live="off">
                        <figure class="hero-slide is-active" aria-hidden="false" role="group" aria-roledescription="slide" aria-label="1 dari 3">
                            <img src="{{ asset('images/standkopi.jpeg') }}" alt="Anggota CILZIE menyiapkan minuman di stan kopi">
                        </figure>
                        <figure class="hero-slide" aria-hidden="true" inert role="group" aria-roledescription="slide" aria-label="2 dari 3">
                            <img src="{{ asset('images/standkopi1.jpeg') }}" alt="Anggota CILZIE berfoto bersama" loading="lazy">
                        </figure>
                        <figure class="hero-slide" aria-hidden="true" inert role="group" aria-roledescription="slide" aria-label="3 dari 3">
                            <img src="{{ asset('images/standkopi2.jpeg') }}" alt="Anggota CILZIE berbagi dan menyiapkan makanan" loading="lazy">
                        </figure>
                    </div>
                    <div class="hero-slide-shade" aria-hidden="true"></div>
                    <p class="art-caption">Tumbuh bersama<br><strong>berdampak nyata.</strong></p>
                    <div class="slider-controls" aria-label="Kontrol slider foto">
                        <button class="slider-arrow" type="button" data-slide-prev aria-label="Foto sebelumnya">&#8249;</button>
                        <div class="slider-dots" aria-label="Pilih foto">
                            <button class="slider-dot is-active" type="button" data-slide-to="0" aria-label="Foto 1" aria-current="true"></button>
                            <button class="slider-dot" type="button" data-slide-to="1" aria-label="Foto 2"></button>
                            <button class="slider-dot" type="button" data-slide-to="2" aria-label="Foto 3"></button>
                        </div>
                        <button class="slider-arrow" type="button" data-slide-next aria-label="Foto berikutnya">&#8250;</button>
                    </div>
                </div>
                <div class="hero-bottom"><span data-slide-count>01 / 03</span><span class="scroll-label">GULIR UNTUK MENJELAJAHI <span aria-hidden="true">&#8595;</span></span></div>
            </div>
        </section>

        <section class="intro-section section-pad" id="tentang" aria-labelledby="about-title">
            <div class="container intro-grid">
                <div>
                    <p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> Tentang CILZIE</p>
                    <h2 class="section-title" id="about-title">Satu komunitas.<br><span>Banyak kemungkinan.</span></h2>
                </div>
                <div class="intro-copy">
                    <p>CILZIE BERSATU adalah komunitas yang mempertemukan orang-orang dengan semangat untuk belajar, berkarya, dan memberi manfaat. Kami percaya perubahan besar dimulai dari langkah kecil yang dilakukan bersama.</p>
                    <a class="dark-link" href="#kontak">Kenali lebih dekat <span aria-hidden="true">&#8599;</span></a>
                </div>
            </div>
            <div class="container values-row">
                <article class="value-item"><span class="value-number">01</span><h3>Kolaborasi</h3><p>Menghubungkan ide dan energi untuk tumbuh bersama.</p></article>
                <article class="value-item"><span class="value-number">02</span><h3>Karya nyata</h3><p>Mengubah kepedulian menjadi aksi yang terasa.</p></article>
                <article class="value-item"><span class="value-number">03</span><h3>Dampak baik</h3><p>Membawa manfaat untuk komunitas dan sekitar.</p></article>
            </div>
        </section>

        <section class="news-section section-pad" id="berita" aria-labelledby="news-title">
            <div class="container">
                <div class="section-heading">
                    <div><p class="eyebrow"><span class="eyebrow-line"></span> Cerita komunitas</p><h2 class="section-title light-title" id="news-title">Berita <span>terbaru</span></h2></div>
                    <p class="section-note">Kabar, cerita, dan hal baik yang sedang kami kerjakan.</p>
                </div>
                <div class="news-grid">
                    @forelse ($berita as $index => $item)
                        <article class="news-card">
                            <a href="{{ route('berita.show', $item->slug) }}" aria-label="Baca berita: {{ $item->judul }}">
                                <div class="news-image {{ ['news-image-one', 'news-image-two', 'news-image-three'][$index % 3] }}">
                                    @if ($item->gambar)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}" alt="Foto berita: {{ $item->judul }}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
                                    @endif
                                    <span class="image-label">{{ $item->category?->name ?: ($item->kategori ?: 'BERITA') }}</span><span class="image-index">{{ sprintf('%02d', $index + 1) }}</span>
                                </div>
                            </a>
                            <div class="news-meta"><time datetime="{{ $item->published_at?->toAtomString() }}">{{ $item->published_at?->format('d/m/Y') }}</time><span>&#8226;</span><span>{{ $item->user?->name ?? 'CILZIE' }}</span></div>
                            @if ($item->tags->isNotEmpty())
                                <div class="news-tag-list" aria-label="Tag berita">
                                    @foreach ($item->tags as $tag)
                                        <a class="news-tag" href="{{ route('tag.show', $tag->slug) }}">{{ $tag->name }}</a>
                                    @endforeach
                                </div>
                            @endif
                            <h3><a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags($item->isi), 145) }}</p>
                        </article>
                    @empty
                        <p class="sample-note">Belum ada berita yang dipublikasikan. Silakan kembali lagi nanti.</p>
                    @endforelse
                </div>
                @if ($berita->isNotEmpty())
                    <a href="{{ route('berita.index') }}" style="display:inline-block;margin-top:30px;color:#e9cb7d;font-size:12px">Lihat semua berita <span aria-hidden="true">&#8594;</span></a>
                @endif
            </div>
        </section>

        <section class="events-section section-pad" id="kegiatan" aria-labelledby="events-title">
            <div class="container events-layout">
                <div class="events-intro"><p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> Bergerak bersama</p><h2 class="section-title" id="events-title">Agenda<br><span>kegiatan.</span></h2><p>Temukan ruang untuk belajar, berkontribusi, dan bertemu dengan teman seperjalanan.</p><span class="sample-note dark-note">Jadwal berikut adalah contoh.</span></div>
                <div class="event-list">
                    <article class="event-item"><div class="event-date"><span>08</span><small>NOV</small></div><div class="event-info"><span class="event-type">KUMPUL KOMUNITAS</span><h3>Ruang Kenal CILZIE</h3><p>Sesi perkenalan dan berbagi cerita anggota</p></div><span class="event-arrow" aria-hidden="true">&#8599;</span></article>
                    <article class="event-item"><div class="event-date"><span>16</span><small>NOV</small></div><div class="event-info"><span class="event-type">KELAS BERBAGI</span><h3>Berangkat dari Ide</h3><p>Lokakarya singkat mengembangkan gagasan</p></div><span class="event-arrow" aria-hidden="true">&#8599;</span></article>
                    <article class="event-item"><div class="event-date"><span>29</span><small>NOV</small></div><div class="event-info"><span class="event-type">AKSI BERSAMA</span><h3>Hari untuk Lingkungan</h3><p>Aksi kolaboratif merawat ruang sekitar</p></div><span class="event-arrow" aria-hidden="true">&#8599;</span></article>
                </div>
            </div>
        </section>

        <section class="gallery-section section-pad" id="galeri" aria-labelledby="gallery-title">
            <div class="container">
                <div class="section-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> Momen kebersamaan</p><h2 class="section-title light-title" id="gallery-title">Ruang untuk <span>bertumbuh.</span></h2></div><p class="section-note">Setiap langkah berarti saat dilakukan bersama.</p></div>
                <div class="gallery-grid" aria-label="Pratinjau galeri komunitas">
                    <div class="gallery-tile gallery-one"><span>01</span><strong>Berbagi cerita</strong></div>
                    <div class="gallery-tile gallery-two"><span>02</span><strong>Belajar bersama</strong></div>
                    <div class="gallery-tile gallery-three"><span>03</span><strong>Berkarya nyata</strong></div>
                </div>
                <p class="sample-note">Galeri foto akan hadir di sini.</p>
            </div>
        </section>

        <section class="contact-section" id="kontak" aria-labelledby="contact-title">
            <div class="container contact-inner"><p class="eyebrow eyebrow-dark"><span class="eyebrow-line"></span> Mari terhubung</p><h2 id="contact-title">Punya ide baik?<br><span>Mari mulai bersama.</span></h2><p>Ingin tahu lebih banyak atau ikut bergerak bersama CILZIE?</p><a class="button button-dark" href="#kegiatan">Jelajahi kegiatan <span aria-hidden="true">&#8599;</span></a><small>Informasi kontak komunitas akan ditambahkan.</small></div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-top"><a class="brand footer-brand" href="#beranda" aria-label="CILZIE BERSATU, ke beranda"><img class="brand-logo" src="{{ asset('images/cilzie-logo.png') }}" alt="Logo CILZIE"></a><p>Bersama, Berkarya, Berdampak.</p><a class="back-top" href="#beranda">Kembali ke atas <span aria-hidden="true">&#8593;</span></a></div>
        <div class="container footer-bottom"><span>&#169; {{ date('Y') }} CILZIE BERSATU</span><span>Komunitas untuk tumbuh dan berdampak bersama.</span></div>
    </footer>
</body>
</html>
