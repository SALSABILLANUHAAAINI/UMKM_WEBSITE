@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UMKM Desa Jubung</title>

  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

  {{-- CSS --}}
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/cardumkm.css') }}">
<script src="{{ asset('js/app.js') }}"></script>
</head>
<body>

  <section class="umkm-section">
    <h1 class="umkm-title">Berbagai Macam UMKM Desa Jubung</h1>

    <div class="umkm-grid">
      <!-- Card 1 -->
      <div class="umkm-card">
        <img src="https://via.placeholder.com/300x200" alt="UMKM 1">
        <h3>Produk UMKM 1</h3>
        <p>Deskripsi singkat tentang produk UMKM ini.</p>
      </div>

      <!-- Card 2 -->
      <div class="umkm-card">
        <img src="https://via.placeholder.com/300x200" alt="UMKM 2">
        <h3>Produk UMKM 2</h3>
        <p>Deskripsi singkat tentang produk UMKM ini.</p>
      </div>

      <!-- Card 3 -->
      <div class="umkm-card">
        <img src="https://via.placeholder.com/300x200" alt="UMKM 3">
        <h3>Produk UMKM 3</h3>
        <p>Deskripsi singkat tentang produk UMKM ini.</p>
      </div>

      <!-- Card 4 -->
      <div class="umkm-card">
        <img src="https://via.placeholder.com/300x200" alt="UMKM 4">
        <h3>Produk UMKM 4</h3>
        <p>Deskripsi singkat tentang produk UMKM ini.</p>
      </div>
    </div>
  </section>

</body>
</html>
@endsection