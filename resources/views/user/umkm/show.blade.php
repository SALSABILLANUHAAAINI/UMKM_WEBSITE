@extends('layouts.app')

@section('title', 'Detail UMKM - ' . $umkm->nama_umkm)

@section('content')

{{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('css/user/umkm/show.css') }}">

<main class="umkm-detail">
  <!-- Bagian Gambar + Judul -->
  <div class="umkm-left">
    <h1 class="umkm-title">{{ $umkm->nama_umkm }}</h1>
    <div class="slider">
      <img src="{{ $umkm->gambar }}" alt="{{ $umkm->nama_umkm }}">
    </div>
  </div>

  <!-- Bagian Deskripsi -->
  <div class="umkm-right">
    <p>{{ $umkm->deskripsi }}</p>
  </div>
</main>

<section class="umkm-accordion">
    <h2 class="accordion-title">Kontak & Alamat</h2>
    
<div class="accordion">
      <!-- KONTAK -->
      <div class="accordion-item">
        <button class="accordion-header">KONTAK</button>
        <div class="accordion-content">
          <table>
            <tr><th>Telepon:</th><td>{{ $umkm->kontak }}</td></tr>
            {{-- kalau mau nambah email tinggal tambahin field di DB + sini --}}
          </table>
        </div>
      </div>

      <!-- ALAMAT -->
      <div class="accordion-item">
        <button class="accordion-header">ALAMAT</button>
        <div class="accordion-content">
          <table>
            <tr><th>Alamat:</th><td>{{ $umkm->alamat }}</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Google Maps -->
  <div class="map-container">
    <iframe src="{{ $umkm->gmaps }}" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
  </div>
</section>

{{-- Accordion Script --}}
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const items = document.querySelectorAll(".accordion-item");
    items.forEach(item => {
      const header = item.querySelector(".accordion-header");
      header.addEventListener("click", () => {
        items.forEach(i => { if (i !== item) i.classList.remove("active"); });
        item.classList.toggle("active");
      });
    });
  });
</script>
@endsection
