@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<section class="umkm-section">
  <h1 class="umkm-title">Berbagai Macam UMKM Desa Jubung</h1>
{{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('css/user/umkm/index.css') }}">
  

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
</section>
@endsection
