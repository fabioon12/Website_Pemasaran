@extends('layouts.mahasiswa')

@section('title', 'Welcome - Sustainable Fashion Archive')

@section('extra-css')
<style>
    :root {
        --archive-black: #000000;
        --nav-height: 70px;
    }

    /* Menggunakan font standar sistem/Inter agar tidak berubah */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: #fff; 
    }

    /* --- Hero Carousel --- */
    .hero-carousel {
        position: relative;
        height: 85vh;
        width: 100%;
        overflow: hidden;
        background-color: var(--archive-black);
        margin-top: calc(var(--nav-height) * -1);
    }

    .carousel-inner, .carousel-item {
        height: 100%;
    }

    .carousel-item img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        filter: brightness(0.5);
    }

    /* --- Hero Content --- */
    .hero-overlay-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        width: 100%;
        color: white;
        text-align: center;
    }

    .hero-title {
        font-size: clamp(2rem, 7vw, 4rem);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        font-size: 0.75rem;
        letter-spacing: 5px;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: block;
    }

    .btn-archive-white {
        border: 1px solid white;
        background: white;
        color: black;
        padding: 15px 35px;
        border-radius: 0;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        transition: 0.3s ease;
        display: inline-block;
    }

    .btn-archive-white:hover {
        background: transparent;
        color: white;
    }

    /* --- Sections --- */
    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 20px;
        color: var(--archive-black);
    }

    .btn-dark-custom {
        background: var(--archive-black);
        color: white;
        padding: 15px 40px;
        border-radius: 0;
        border: none;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: 0.3s;
    }
     /* --- Sponsorship Section --- */
    .sponsorship-section {
        background-color: #fbfbfb; /* Warna krem sangat muda */
        background-image: radial-gradient(#eadfd2 0.5px, transparent 0.5px); /* Efek bintik halus jika ingin */
        background-size: 20px 20px;
    }

    .calling-text {
        font-size: 0.8rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: #666;
        font-weight: 500;
    }

    .sponsorship-title {
        font-family: 'Playfair Display', serif; /* Pastikan font ini tersedia atau gunakan font standar serif */
        font-size: clamp(1.5rem, 4vw, 2.5rem);
        color: #222;
        margin-bottom: 1.5rem;
    }

    .sponsorship-title em {
        font-style: italic;
        color: #b38e5d; /* Warna emas/coklat soft */
        font-family: 'Playfair Display', serif;
    }

    .sponsorship-description {
        max-width: 750px;
        margin: 0 auto;
        color: #555;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .target-list {
        font-weight: 600;
        color: #333;
        margin-top: 1.5rem;
        font-size: 0.95rem;
    }

    .btn-sponsorship {
        background: #1a1a1a;
        color: white;
        padding: 18px 45px;
        border-radius: 12px; /* Sesuai gambar yang agak rounded */
        font-size: 1.1rem;
        font-weight: 500;
        transition: 0.3s;
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .btn-sponsorship:hover {
        background: #333;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.15);
    }

    .sponsorship-footer {
        font-size: 0.85rem;
        color: #888;
        letter-spacing: 1px;
    }
</style>
@endsection

@section('content')
{{-- HERO SLIDESHOW --}}
<header class="hero-carousel">
    <div id="archiveHero" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=2070" alt="Slide 1">
            </div>
            <div class="carousel-item" data-bs-interval="1000">
                <img src="https://media.istockphoto.com/id/1151423624/id/foto/tampilan-gadis-yang-dipotong-dalam-pakaian-karang-hidup-berpose-di-bangku-di-atas-biru.jpg?s=2048x2048&w=is&k=20&c=kVJN23gnfbBhf7hhiuD5wr4rFvOzKml3XjLz4ZHXVtM=" alt="Slide 2">
            </div>
            <div class="carousel-item" data-bs-interval="1000">
                <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?q=80&w=1887" alt="Slide 3">
            </div>
        </div>
    </div>

    <div class="hero-overlay-content">
        <div class="container px-4">
            <span class="hero-subtitle" data-aos="fade-down">Sustainable Fashion</span>
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="200">The Archive</h1>
            <p class="lead mb-5 d-none d-md-block" data-aos="fade-up" data-aos-delay="400" style="font-weight: 400; max-width: 700px; margin: 0 auto 3rem; letter-spacing: 1px;">
                Prolonging fashion works through digital archiving and rental.
            </p>
            <div data-aos="zoom-in" data-aos-delay="600">
                <a href="{{ url('/catalog') }}" class="btn-archive-white">Explore Catalogue</a>
            </div>
        </div>
    </div>
</header>

{{-- ABOUT SECTION --}}
<section class="container py-5 mt-5">
    <div class="row justify-content-center text-center py-5">
        <div class="col-lg-8">
            <h2 class="fw-bold text-uppercase mb-4" data-aos="fade-up" style="letter-spacing: 2px;">About Our Program</h2>
            <p class="text-muted" data-aos="fade-up" data-aos-delay="200" style="line-height: 1.8;">
                Our sustainable fashion program is dedicated to preserving and prolonging the life of fashion works through digital archiving and a rental system.
            </p>
        </div>
    </div>

    <div class="row g-4 text-center py-5">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-icon"><i class="bi bi-archive"></i></div>
            <h6 class="fw-bold text-uppercase" style="letter-spacing: 1px;">Digital Archive</h6>
            <p class="small text-muted">Comprehensive digital documentation of fashion works.</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-icon"><i class="bi bi-calendar-event"></i></div>
            <h6 class="fw-bold text-uppercase" style="letter-spacing: 1px;">Rental Service</h6>
            <p class="small text-muted">Rent curated fashion pieces for special occasions.</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
            <div class="feature-icon"><i class="bi bi-recycle"></i></div>
            <h6 class="fw-bold text-uppercase" style="letter-spacing: 1px;">Sustainability</h6>
            <p class="small text-muted">Reduce fashion waste through shared access.</p>
        </div>
    </div>
</section>

{{-- CALL TO ACTION --}}
<section class="bg-light py-5 mt-5">
    <div class="container text-center py-5">
        <h2 class="fw-bold text-uppercase mb-3" data-aos="fade-down" style="letter-spacing: 2px;">Ready to Explore?</h2>
        <p class="text-muted mb-4" data-aos="fade-up">Browse our curated collection of fashion works available for rent</p>
        <div data-aos="zoom-in">
            <a href="{{ url('/catalog') }}" class="btn-dark-custom text-decoration-none">View Catalogue</a>
        </div>
    </div>
</section>
<section class="sponsorship-section py-5">
    <div class="container text-center py-5">
        <div class="mb-2" data-aos="fade-up">
            <span class="calling-text">CALLING FOR EVENT & TALENT</span>
        </div>
        
        <h2 class="sponsorship-title" data-aos="fade-up" data-aos-delay="100">
            Butuh outfit yang <em>standout</em> untuk acaramu?
        </h2>

        <div class="sponsorship-description mb-4" data-aos="fade-up" data-aos-delay="200">
            <p>
                Kami menyediakan sponsorship busana dari karya mahasiswa untuk mendukung penampilan terbaikmu di panggung.
                Dapatkan peminjaman busana eksklusif dengan sistem kolaborasi (exposure & feedback).
            </p>
        </div>

        <div class="target-list mb-5" data-aos="fade-up" data-aos-delay="300">
            <p>
                <strong>Untuk:</strong> Miss / Putra Putri &bull; Duta &bull; MC &bull; Beauty Event &bull; Lomba &bull; dll
            </p>
        </div>

        <div class="mb-4" data-aos="zoom-in" data-aos-delay="400">
            @php
                $whatsappNumber = "+6281231238267"; 
                $message = urlencode("Halo! Saya tertarik untuk mengajukan sponsorship busana untuk event saya. Boleh minta info lebih lanjut?");
            @endphp
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $message }}" 
                target="_blank" 
                class="btn btn-sponsorship px-5 py-3 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp"></i> Ajukan Sponsorship
            </a>
        </div>

        <div class="sponsorship-footer" data-aos="fade-up" data-aos-delay="500">
            <span>Respon cepat &bull; Sistem kolaborasi &bull; Terbatas</span>
        </div>
    </div>
</section>
@endsection