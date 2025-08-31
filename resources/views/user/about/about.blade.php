@extends('layouts.app')

@section('title', 'Tentang UMKM Desa Jubung')

@section('styles')
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;600;700&display=swap"
      rel="stylesheet">

    {{-- CSS khusus halaman about --}}
    <link rel="stylesheet" href="{{ asset('css/user/about/about.css') }}">
@endsection

@section('content')
    <!-- JUDUL UTAMA -->
    <header class="about-header">
        <h1>Tentang UMKM Desa Jubung</h1>
    </header>

    <!-- SECTION 1: Gambar kiri, teks kanan -->
    <section class="about-section">
        <div class="container about-grid">
            <div class="about-image">
                <img src="{{ asset('images/umkm.jpg') }}" alt="UMKM Desa Jubung" class="about-img">
            </div>
            <div class="about-content">
                <span class="about-number">01</span>
                <h2 class="about-title">Pemberdayaan Potensi Lokal</h2>
                <p class="about-desc">
                    UMKM Desa Jubung hadir untuk memberdayakan potensi masyarakat desa melalui berbagai produk kreatif
                    dan inovatif. Kami berkomitmen menjaga kualitas, memberdayakan pelaku usaha lokal, dan membuka
                    peluang ekonomi yang lebih luas.
                </p>
            </div>
        </div>
    </section>

    <!-- SECTION 2: Gambar kanan, teks kiri -->
    <section class="about-section alt">
        <div class="container about-grid">
            <div class="about-content">
                <span class="about-number">02</span>
                <h2 class="about-title">Inovasi & Keberlanjutan</h2>
                <p class="about-desc">
                    Dengan strategi tepat dan pemasaran digital modern, UMKM Desa Jubung ingin menciptakan produk yang
                    tidak hanya bernilai ekonomi tetapi juga membawa kebanggaan serta keberlanjutan bagi desa.
                </p>
            </div>
            <div class="about-image">
                <img src="{{ asset('images/umkm2.jpg') }}" alt="UMKM Desa Jubung 2" class="about-img">
            </div>
        </div>
    </section>

    <!-- DESKRIPSI DENGAN LATAR PASTEL -->
    <section class="pastel-section">
        <div class="container pastel-inner">
            <p class="pastel-kicker">The Mission</p>
            <h3 class="pastel-title">
                UNTUK MEMBANTU UMKM DESA JUBUNG BERKEMBANG DENGAN STRATEGI YANG TEPAT,
                BRAND YANG KUAT, SERTA PEMASARAN DIGITAL YANG MODERN.
            </h3>
            <p class="pastel-text">
                Karena kami ingin memberdayakan para pelaku usaha untuk membangun bisnis yang
                membanggakan dan berkelanjutan.
            </p>
        </div>
    </section>
@endsection
