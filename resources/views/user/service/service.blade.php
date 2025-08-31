@extends('layouts.app')

@section('title', 'Service UMKM Desa Jubung')

@section('content')
<section class="service-section">

 {{-- CSS & JS --}}
  <link rel="stylesheet" href="{{ asset('css/user/service/service.css') }}">
  <script src="{{ asset('js/katalog.js') }}"></script>
</head>
<body>


    <!-- HEADER -->
    <div class="service-header">
        <h1 class="service-title">Service UMKM Desa Jubung</h1>
        <p class="service-subtitle">
            Silakan isi form berikut untuk mendaftarkan UMKM Anda.  
            Data akan diteruskan ke admin untuk diproses lebih lanjut.
        </p>
    </div>

    <!-- FORM -->
    <form action="#" method="POST" class="service-form">

        <!-- 1. Data UMKM -->
        <div class="form-block">
            <h2 class="block-title">1. Data UMKM</h2>
            <div class="form-group">
                <label for="brand">Nama UMKM*</label>
                <input type="text" id="brand" name="brand" required>
            </div>
            <div class="form-group">
                <label for="owner">Nama Pemilik / Penanggung Jawab*</label>
                <input type="text" id="owner" name="owner" required>
            </div>
            <div class="form-group">
                <label for="address">Alamat UMKM*</label>
                <textarea id="address" name="address" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label for="phone">Nomor Telepon / WhatsApp*</label>
                <input type="text" id="phone" name="phone" required>
            </div>
        </div>

        <!-- 2. Data Produk -->
        <div class="form-block">
            <h2 class="block-title">2. Data Produk</h2>
            <div class="form-group">
                <label for="product">Nama Produk*</label>
                <input type="text" id="product" name="product" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi Produk*</label>
                <textarea id="description" name="description" rows="4" placeholder="Tulis deskripsi singkat max 3-5 kalimat" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Harga Produk (satuan/jasa)*</label>
                <input type="text" id="price" name="price" required>
            </div>
        </div>

        <!-- 3. Informasi Tambahan -->
        <div class="form-block">
            <h2 class="block-title">3. Informasi Tambahan (Opsional)</h2>
            <div class="form-group">
                <label for="social">Link Sosial Media / Marketplace</label>
                <input type="text" id="social" name="social" placeholder="Instagram, Facebook, Shopee, Tokopedia...">
            </div>
            <div class="form-group">
                <label for="store">Lokasi Penjualan Offline</label>
                <input type="text" id="store" name="store" placeholder="Alamat toko/kios jika ada">
            </div>
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn-submit">Kirim Data</button>
        </div>
    </form>
</section>
@endsection
