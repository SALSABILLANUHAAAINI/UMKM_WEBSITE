@extends('admin.partials.sidebar')
@section('title', 'Tambah UMKM')
@section('content')

<link rel="stylesheet" href="{{ asset('css/admin/umkm/tambahumkm.css') }}">

<div class="umkm-container">
  <h1 class="title">Tambah UMKM</h1>

  {{-- Dummy form (belum ada route store) --}}
  <form action="#" method="POST" enctype="multipart/form-data" class="umkm-form">
    @csrf

    <!-- Judul -->
    <div class="form-group">
      <label for="judul">Judul UMKM</label>
      <input type="text" id="judul" name="judul" class="form-input" placeholder="Masukkan judul UMKM" required>
    </div>

    <!-- Upload Gambar -->
    <div class="form-group">
      <label for="gambar">Upload Gambar</label>
      <div class="upload-box" id="drop-area">
        <p>Drag & drop untuk upload<br>atau klik untuk pilih</p>
        <input type="file" id="gambar" name="gambar" class="file-input" hidden>
      </div>
    </div>

    <!-- Deskripsi -->
    <div class="form-group">
      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" class="form-input" rows="4" placeholder="Tulis deskripsi UMKM..."></textarea>
    </div>

    <!-- Alamat -->
    <div class="form-group">
      <label for="alamat">Alamat</label>
      <textarea id="alamat" name="alamat" class="form-input" rows="2" placeholder="Masukkan alamat UMKM..."></textarea>
    </div>

    <!-- Kontak -->
    <div class="form-group">
      <label for="kontak">Kontak</label>
      <input type="text" id="kontak" name="kontak" class="form-input" placeholder="Nomor HP / WhatsApp / Email">
    </div>

    <!-- Link Maps -->
    <div class="form-group">
      <label for="maps">Link Google Maps</label>
      <input type="url" id="maps" name="maps" class="form-input" placeholder="https://goo.gl/maps/xxx">
    </div>

   <!-- Tombol -->
<div class="form-actions">
  <button type="submit" class="btn submit">✅ Simpan</button>
  <a href="javascript:history.back()" class="btn cancel">❌ Batal</a>
</div>


<script>
  const dropArea = document.getElementById("drop-area");
  const fileInput = document.getElementById("gambar");

  dropArea.addEventListener("click", () => fileInput.click());

  dropArea.addEventListener("dragover", (e) => {
    e.preventDefault();
    dropArea.classList.add("dragover");
  });

  dropArea.addEventListener("dragleave", () => {
    dropArea.classList.remove("dragover");
  });

  dropArea.addEventListener("drop", (e) => {
    e.preventDefault();
    dropArea.classList.remove("dragover");
    fileInput.files = e.dataTransfer.files;
    dropArea.querySelector("p").textContent = fileInput.files[0].name;
  });

  fileInput.addEventListener("change", () => {
    if (fileInput.files.length > 0) {
      dropArea.querySelector("p").textContent = fileInput.files[0].name;
    }
  });
</script>

@endsection
