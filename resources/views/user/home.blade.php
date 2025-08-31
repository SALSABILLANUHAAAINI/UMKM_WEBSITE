@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="umkm-section py-12">
    <div class="umkm-container flex flex-col lg:flex-row items-center justify-between gap-8 px-6 lg:px-16">
        <!-- Left Image -->
        <div class="umkm-image flex-1">
            <img src="https://picsum.photos/400/500?random=1" alt="UMKM Left" class="rounded-xl shadow-lg">
        </div>

        <!-- Text Content -->
        <div class="umkm-text flex-1 text-center lg:text-left">
            <h3 class="sub-title text-lg font-semibold text-gray-600">Usaha Mikro, Kecil, dan Menengah</h3>
            <h1 class="main-title text-3xl lg:text-4xl font-bold mt-4 leading-relaxed">
                WEBSITE UMKM HADIR UNTUK MEMBERIKAN INFORMASI DAN INSPIRASI
            </h1>
            <p class="goal-text text-xl text-blue-700 font-semibold mt-4">MEMBANGUN UMKM LEBIH BERDAYA</p>
            <p class="desc-text text-gray-700 mt-6 leading-relaxed">
                Di website ini terdapat berbagai UMKM serta informasi seputar dunia usaha mikro, kecil, dan menengah. 
                Kami hadir untuk memberikan wawasan dan inspirasi bagi perkembangan UMKM di Indonesia.
            </p>
        </div>

        <!-- Right Image -->
        <div class="umkm-image flex-1">
            <img src="https://picsum.photos/400/500?random=2" alt="UMKM Right" class="rounded-xl shadow-lg">
        </div>
    </div>
</section>

{{-- Logo Slider --}}
<section class="logo-slider py-10 bg-gray-50">
    <div class="slider-track flex items-center justify-center gap-8 overflow-x-auto px-6">
        @for ($i = 11; $i <= 15; $i++)
            <div class="slide flex-shrink-0">
                <img src="https://picsum.photos/100/100?random={{ $i }}" alt="Logo {{ $i }}" 
                     class="rounded-full shadow-md">
            </div>
        @endfor
    </div>
</section>

{{-- Highlight UMKM --}}
<section class="highlight" style="background-image: url('https://picsum.photos/1200/600?random=30');">
    <div class="highlight-box">
        <h2>UMKM Desa Jubung</h2>
        <p>
            UMKM Desa Jubung adalah jantung perekonomian masyarakat Jubung. 
            Dengan berbagai produk lokal yang unik, mulai dari kerajinan tangan, 
            kuliner tradisional, hingga inovasi baru yang terus bermunculan, 
            UMKM Jubung tidak hanya memperkuat kemandirian warga, 
            tetapi juga menjadi daya tarik bagi pengunjung dari luar daerah.
        </p>
        <a href="{{ route('umkm.index') }}" class="btn">Lihat Selengkapnya</a>
    </div>
</section>

{{-- Katalog Dummy --}}
<div class="katalog-card">
    <img src="{{ asset('images/produk1.jpg') }}" alt="Produk 1">
    <div class="katalog-info">
        <h3>Alfred Christensen Chair - Floral</h3>
        <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
    </div>
</div>

{{-- Dynamic UMKM Cards --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-2xl md:text-3xl font-bold text-center mb-10 uppercase tracking-wide">
            Berbagai Macam UMKM Desa Jubung
        </h2>

        <div class="umkm-grid">
    @foreach ($umkms as $umkm)
      <div class="umkm-card">
        <img src="{{ $umkm->gambar ?? 'https://via.placeholder.com/300x200' }}" alt="{{ $umkm->nama_umkm }}">
        <h3 class="umkm-name">{{ $umkm->nama_umkm }}</h3>
        <p class="umkm-desc">{{ Str::limit($umkm->deskripsi, 80) }}</p>
        <a href="{{ route('umkm.show', $umkm->id) }}" class="btn-detail">Lihat Detail</a>
      </div>
    @endforeach
  </div>


        <div class="umkm-more">
            <a href="{{ route('umkm.index') }}" class="umkm-button">Lihat Semua UMKM</a>
        </div>
    </div>
</section>

@endsection
