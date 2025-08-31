@extends('layouts.app')

@section('title', 'Katalog UMKM Desa Jubung')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/user/katalog/cardkatalog.css') }}">
@endsection

@section('content')
<div class="katalog-container">

    {{-- Judul --}}
    <h1 class="katalog-title">Katalog UMKM Desa Jubung</h1>

    {{-- Card Produk Dummy --}}
    <div class="katalog-grid">

        <div class="katalog-card">
            <img src="https://picsum.photos/500/300?random=1" alt="Produk 1">
            <div class="katalog-info">
                <h3>Alfred Christensen Chair - Floral</h3>
                <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <div class="katalog-card">
            <img src="https://picsum.photos/500/300?random=2" alt="Produk 2">
            <div class="katalog-info">
                <h3>Danish Cabinetmaker Sofa - Espresso</h3>
                <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <div class="katalog-card">
            <img src="https://picsum.photos/500/300?random=3" alt="Produk 3">
            <div class="katalog-info">
                <h3>Travertine Entry Table</h3>
                <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <div class="katalog-card">
            <img src="https://picsum.photos/500/300?random=4" alt="Produk 4">
            <div class="katalog-info">
                <h3>Wicker Rattan Armchair</h3>
                <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <div class="katalog-card">
            <img src="https://picsum.photos/500/300?random=5" alt="Produk 5">
            <div class="katalog-info">
                <h3>Ayam Goreng</h3>
                <a href="{{ route('katalog') }}" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

    </div>
</div>
@endsection
