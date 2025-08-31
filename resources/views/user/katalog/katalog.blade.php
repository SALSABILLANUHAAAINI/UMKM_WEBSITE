@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<link rel="stylesheet" href="{{ asset('css/user/katalog/katalog.css') }}">

@php
  // Dummy data produk pakai lorempicsum
  $produk = [
    [
      'nama' => 'Macaroon Raspberry',
      'harga' => 'Rp 15.000',
      'deskripsi' => 'Raspberry segar dengan krim lembut, manis-asam seimbang.',
      'gambar' => 'https://picsum.photos/seed/raspberry/500/400',
    ],
    [
      'nama' => 'Macaroon Coconut',
      'harga' => 'Rp 14.000',
      'deskripsi' => 'Kelapa parut alami, wangi dan renyah.',
      'gambar' => 'https://picsum.photos/seed/coconut/500/400',
    ],
    [
      'nama' => 'Macaroon Matcha',
      'harga' => 'Rp 16.000',
      'deskripsi' => 'Matcha premium Jepang, aftertaste pahit-manis yang elegan.',
      'gambar' => 'https://picsum.photos/seed/matcha/500/400',
    ],
  ];

  // Dummy data toko
  $toko = (object) [
    'nama_toko' => 'UMKM Jubung',
    'deskripsi' => 'Produk rumahan dengan rasa nostalgia, dibuat harian dari bahan lokal pilihan.'
  ];
@endphp

<main class="katalog">
  <div class="produk-display">
    <img id="mainImage" src="{{ $produk[0]['gambar'] }}" alt="Produk Utama" class="main-img">

    <div class="thumbnail-container">
      @foreach($produk as $item)
        <img src="{{ $item['gambar'] }}"
             data-nama="{{ $item['nama'] }}"
             data-harga="{{ $item['harga'] }}"
             data-deskripsi="{{ $item['deskripsi'] }}"
             onclick="changeImage(this)">
      @endforeach
    </div>
  </div>

  <div class="produk-deskripsi">
    <h2 id="produkNama">{{ $produk[0]['nama'] }}
      <span class="harga" id="produkHarga">{{ $produk[0]['harga'] }}</span>
    </h2>
    <p id="produkDesc">{{ $produk[0]['deskripsi'] }}</p>

    <hr>
    <p><strong>Toko:</strong> {{ $toko->nama_toko }}</p>
    <p>{{ $toko->deskripsi }}</p>
  </div>
</main>

<script>
  function changeImage(el) {
    document.getElementById('mainImage').src = el.src;
    document.getElementById('produkNama').innerText = el.dataset.nama;
    document.getElementById('produkHarga').innerText = el.dataset.harga;
    document.getElementById('produkDesc').innerText = el.dataset.deskripsi;
  }
</script>
@endsection
