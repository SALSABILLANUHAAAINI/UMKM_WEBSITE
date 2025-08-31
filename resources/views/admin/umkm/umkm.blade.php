@extends('admin.partials.sidebar')

@section('title', 'Setting UMKM')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin/umkm.css') }}">

<div class="produk-container">

  <!-- Header -->
  <div class="produk-header">
    <h1 class="produk-title">UMKM - Admin Setting</h1>
    <div class="produk-actions">
      <a href="/admin/tambahumkm" class="btn tambah">+ Tambah Produk</a>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="hero-section">
    <h2 class="hero-title">Hero Section</h2>
    <div class="hero-card">
      <div class="hero-body">
        <p class="hero-desc">
          Ini adalah bagian hero section. Kamu bisa menampilkan banner, tagline, atau informasi singkat UMKM di sini.
        </p>
        <div class="hero-btn-group">
          <button class="btn edit" onclick="openHeroModal()"> Edit Hero</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit Hero -->
  <div id="heroModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeHeroModal()">&times;</span>
      <h2>Edit Hero Section</h2>
      <form>
        <div class="form-group">
          <label for="heroTitle">Judul Hero</label>
          <input type="text" id="heroTitle" name="heroTitle" class="form-control" placeholder="Masukkan judul hero...">
        </div>
        <div class="form-actions">
          <button type="submit" class="btn submit"> Simpan</button>
          <button type="button" class="btn cancel" onclick="closeHeroModal()"> Batal</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Daftar Produk (Dummy) -->
  <div class="produk-list">
    <div class="produk-card">
      <img src="https://picsum.photos/500/300?random=1" alt="Macaroon" class="produk-img">
      <div class="produk-body">
        <h2 class="produk-nama">Macaroon</h2>
        <p class="produk-desc">
          Raspberry segar, kelapa parut alami, butter premium & gula halus.
        </p>
        <div class="produk-btn-group">
          <button class="btn edit"> Edit</button>
          <button class="btn hapus"> Hapus</button>
        </div>
      </div>
    </div>

    <div class="produk-card">
      <img src="https://picsum.photos/500/300?random=2" alt="Cookies" class="produk-img">
      <div class="produk-body">
        <h2 class="produk-nama">Cookies</h2>
        <p class="produk-desc">
          Dipanggang renyah dengan choco chips melimpah.
        </p>
        <div class="produk-btn-group">
          <button class="btn edit"> Edit</button>
          <button class="btn hapus"> Hapus</button>
        </div>
      </div>
    </div>

    <div class="produk-card">
      <img src="https://picsum.photos/500/300?random=3" alt="Brownies" class="produk-img">
      <div class="produk-body">
        <h2 class="produk-nama">Brownies</h2>
        <p class="produk-desc">
          Brownies coklat pekat dengan tekstur fudgy dan aroma butter.
        </p>
        <div class="produk-btn-group">
          <button class="btn edit"> Edit</button>
          <button class="btn hapus"> Hapus</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Script Modal -->
<script>
  function openHeroModal() {
    document.getElementById("heroModal").style.display = "block";
  }
  function closeHeroModal() {
    document.getElementById("heroModal").style.display = "none";
  }
</script>

@endsection
