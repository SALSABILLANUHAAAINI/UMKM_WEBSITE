@extends('admin.partials.sidebar')

@section('title', 'Tentang Kami Setting')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/tentang.css') }}">

<h1 class="title-page">Tentang Kami - Admin Setting</h1>

<form action="#" method="POST" enctype="multipart/form-data" class="form-tentang">
    @csrf

    <!-- Hero Section -->
    <div class="form-group">
        <label for="hero">Hero Section</label>
        <input type="text" id="hero" name="hero" placeholder="Masukkan teks hero section..." required>
    </div>

    <!-- Upload Gambar 1 -->
    <div class="form-group">
        <label for="image1">Tambah Gambar 1</label>
        <div class="upload-box">
            <input type="file" id="image1" name="image1" class="upload-input">
            <div class="upload-placeholder">
                <span>Drag & drop untuk upload<br>atau klik untuk pilih</span>
            </div>
        </div>
    </div>

    <!-- Upload Gambar 2 -->
    <div class="form-group">
        <label for="image2">Tambah Gambar 2</label>
        <div class="upload-box">
            <input type="file" id="image2" name="image2" class="upload-input">
            <div class="upload-placeholder">
                <span>Drag & drop untuk upload<br>atau klik untuk pilih</span>
            </div>
        </div>
    </div>

    <!-- Judul -->
    <div class="form-group">
        <label for="title">Judul</label>
        <input type="text" id="title" name="title" required>
    </div>

    <!-- Deskripsi 1 -->
    <div class="form-group">
        <label for="desc1">Deskripsi 1</label>
        <textarea id="desc1" name="desc1" rows="4" required></textarea>
    </div>

    <!-- Deskripsi 2 -->
    <div class="form-group">
        <label for="desc2">Deskripsi 2</label>
        <textarea id="desc2" name="desc2" rows="4"></textarea>
    </div>

    <!-- Keterangan Website -->
    <div class="form-group">
        <label for="webdesc">Keterangan Website</label>
        <textarea id="webdesc" name="webdesc" rows="3"></textarea>
    </div>

    <!-- Tombol Submit -->
    <div class="form-actions">
        <button type="submit" class="btn-submit">Simpan Data</button>
    </div>
</form>
@endsection
