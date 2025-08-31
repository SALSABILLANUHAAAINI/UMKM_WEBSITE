@extends('admin.partials.sidebar')

@section('title', 'Katalog Setting')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/katalogsetting.css') }}">

<div class="katalog-container">

    <!-- Header -->
    <div class="katalog-header">
        <h2 class="katalog-title">Katalog Setting</h2>
        <a href="{{ route('tambahkatalog') }}" class="btn tambah">➕ Tambah Produk</a>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-card">
            <h3 class="hero-title">Explore Our Clients</h3>
            <p class="hero-sub">Tampilkan katalog terbaikmu di sini</p>
            <button class="btn edit" id="btnEditHero">✏️ Edit Hero</button>
        </div>
    </div>

    <!-- Grid Produk -->
    <h3 class="title-sub">Daftar Produk</h3>
    <div class="produk-grid">
        <!-- Contoh Card Produk -->
        <div class="produk-card">
            <img src="https://picsum.photos/300/200?random=1" class="produk-img" alt="Produk">
            <div class="produk-body">
                <h4 class="produk-nama">Macaroon</h4>
                <p class="produk-sub">Manis & lembut</p>
                <p class="produk-harga">Rp 15.000</p>
                <p class="produk-desc">Raspberry segar, kelapa parut alami, butter premium & gula halus.</p>
                <div class="produk-btn-group">
                    <button class="btn edit">Edit</button>
                    <button class="btn hapus">Hapus</button>
                </div>
            </div>
        </div>

        <div class="produk-card">
            <img src="https://picsum.photos/300/200?random=2" class="produk-img" alt="Produk">
            <div class="produk-body">
                <h4 class="produk-nama">Cookies</h4>
                <p class="produk-sub">Coklat Premium</p>
                <p class="produk-harga">Rp 20.000</p>
                <p class="produk-desc">Dipanggang renyah dengan choco chips melimpah.</p>
                <div class="produk-btn-group">
                    <button class="btn edit">Edit</button>
                    <button class="btn hapus">Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hero -->
<div id="heroModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeHero">&times;</span>
    <h3>Edit Hero Section</h3>
    <form>
      <div class="form-group">
        <label>Judul Hero</label>
        <input type="text" class="form-control" value="Explore Our Clients">
      </div>
      <div class="form-group">
        <label>Subjudul</label>
        <textarea class="form-control">Tampilkan katalog terbaikmu di sini</textarea>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn submit">✅ Simpan</button>
        <button type="button" class="btn cancel" id="cancelHero">❌ Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
    // Hero Modal
    document.getElementById("btnEditHero").onclick = () => {
        document.getElementById("heroModal").style.display = "block";
    };
    document.getElementById("closeHero").onclick = () => {
        document.getElementById("heroModal").style.display = "none";
    };
    document.getElementById("cancelHero").onclick = () => {
        document.getElementById("heroModal").style.display = "none";
    };
</script>
@endsection
