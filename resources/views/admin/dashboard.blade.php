@extends('admin.partials.sidebar')  

@section('title', 'Admin Dashboard')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<!-- Hero Section -->
<section class="admin-hero text-white py-16">
  <div class="container mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-4">Dashboard Admin</h1>
    <p class="text-lg">Selamat datang di halaman Admin Website UMKM Desa Jubung</p>
  </div>
</section>

<!-- Statistik Ringkas -->
<section class="py-12 bg-gray-100">
  <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
    
    <div class="stat-card">
      <h3 class="stat-value text-pink-500">25</h3>
      <p class="stat-label">Jumlah UMKM</p>
    </div>

    <div class="stat-card">
      <h3 class="stat-value text-yellow-500">120</h3>
      <p class="stat-label">Total Produk</p>
    </div>

    <div class="stat-card">
      <h3 class="stat-value text-teal-500">35</h3>
      <p class="stat-label">Kategori</p>
    </div>

    <div class="stat-card">
      <h3 class="stat-value text-indigo-500">5</h3>
      <p class="stat-label">Admin Aktif</p>
    </div>

  </div>
</section>

<!-- Quick Action -->
<section class="py-12">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Menu Cepat</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <a href="/admin/umkm" class="quick-card">
        <img src="{{ asset('images/umkm-icon.png') }}" alt="UMKM" class="w-16 h-16 mx-auto mb-4">
        <h3 class="text-lg font-semibold">Kelola UMKM</h3>
        <p class="text-sm text-gray-500 mt-2">Tambah, edit, dan hapus data UMKM</p>
      </a>

      <a href="/admin/katalog" class="quick-card">
        <img src="{{ asset('images/katalog-icon.png') }}" alt="Katalog" class="w-16 h-16 mx-auto mb-4">
        <h3 class="text-lg font-semibold">Kelola Katalog</h3>
        <p class="text-sm text-gray-500 mt-2">Atur produk dan katalog UMKM</p>
      </a>

      <a href="/admin/users" class="quick-card">
        <img src="{{ asset('images/users-icon.png') }}" alt="Users" class="w-16 h-16 mx-auto mb-4">
        <h3 class="text-lg font-semibold">Kelola User</h3>
        <p class="text-sm text-gray-500 mt-2">Atur akun admin dan user</p>
      </a>

    </div>
  </div>
</section>

<!-- Preview Konten -->
<section class="py-12 bg-gray-50">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Preview Konten</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      
      <!-- Preview UMKM -->
      <div class="preview-card">
        <h3 class="preview-title">Preview UMKM</h3>
        <img src="{{ asset('images/umkm1.jpg') }}" alt="UMKM Preview" class="preview-image">
        <p class="preview-desc">Contoh tampilan data UMKM di halaman utama.</p>
      </div>

      <!-- Preview Katalog -->
      <div class="preview-card">
        <h3 class="preview-title">Preview Katalog</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          
          <!-- Card Produk 1 -->
          <div class="produk-card">
            <img src="https://via.placeholder.com/400x250" alt="Produk" class="produk-img">
            <div class="produk-body">
              <h3>Macaroon</h3>
              <p class="produk-sub">Manis, lembut, dan renyah</p>
              <p class="produk-price">Rp 15.000</p>
              <p class="produk-desc">Raspberry segar, kelapa parut alami, butter premium & gula halus.</p>
            </div>
            <div class="produk-footer">
              <button class="btn-edit">Edit</button>
              <button class="btn-hapus">Hapus</button>
            </div>
          </div>

          <!-- Card Produk 2 -->
          <div class="produk-card">
            <img src="https://via.placeholder.com/400x250" alt="Produk" class="produk-img">
            <div class="produk-body">
              <h3>Cookies</h3>
              <p class="produk-sub">Coklat premium</p>
              <p class="produk-price">Rp 20.000</p>
              <p class="produk-desc">Dipanggang renyah dengan choco chips melimpah.</p>
            </div>
            <div class="produk-footer">
              <button class="btn-edit">Edit</button>
              <button class="btn-hapus">Hapus</button>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
@endsection
