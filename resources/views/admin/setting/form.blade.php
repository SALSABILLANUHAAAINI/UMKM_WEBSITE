@extends('admin.partials.sidebar')

@section('title', 'Form UMKM')

@section('content')
<section class="service-section">

 {{-- CSS & JS --}}
  <link rel="stylesheet" href="{{ asset('css/admin/form.css') }}">
  <script src="{{ asset('js/katalog.js') }}"></script>
</head>
<body>


    <!-- HEADER -->
    <div class="service-header">
        <h1 class="service-title">Service UMKM Desa Jubung</h1>
        <p class="service-subtitle">
            Silakan isi form berikut untuk mendaftarkan UMKM Anda.  
            Data akan diteruskan ke admin untuk diproses lebih lanjut.
        </p>
    </div>

    <!-- FORM -->
    <form action="#" method="POST" class="service-form">
        @csrf

        <!-- Data Personal -->
        <div class="form-grid">
            <div class="form-group">
                <label for="name">Nama Lengkap*</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email*</label>
                <input type="email" id="email" name="email" required>
            </div>
        </div>

        <!-- Data Usaha -->
        <div class="form-grid">
            <div class="form-group">
                <label for="brand">Nama UMKM / Brand*</label>
                <input type="text" id="brand" name="brand" required>
            </div>

            <div class="form-group">
                <label for="website">Website (opsional)</label>
                <input type="url" id="website" name="website">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="instagram">Instagram UMKM*</label>
                <input type="text" id="instagram" name="instagram" required>
            </div>

            <div class="form-group">
                <label for="location">Lokasi*</label>
                <input type="text" id="location" name="location" required>
            </div>
        </div>

        <!-- Pilihan Dropdown -->
        <div class="form-group">
            <label for="industry">Jenis Usaha*</label>
            <select id="industry" name="industry" required>
                <option value="">-- Pilih Jenis Usaha --</option>
                <option value="kuliner">Kuliner</option>
                <option value="fashion">Fashion</option>
                <option value="kerajinan">Kerajinan</option>
                <option value="pertanian">Pertanian</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label for="duration">Sudah berapa lama usaha ini berjalan?</label>
            <select id="duration" name="duration">
                <option value="">-- Pilih Lama Usaha --</option>
                <option value="baru">Kurang dari 1 tahun</option>
                <option value="1-3">1 - 3 tahun</option>
                <option value="3-5">3 - 5 tahun</option>
                <option value="5plus">Lebih dari 5 tahun</option>
            </select>
        </div>

        <!-- Checkbox Services -->
        <div class="form-group">
            <label>Jenis Bantuan yang dibutuhkan*</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="services[]" value="branding"> Branding & Identitas Usaha</label>
                <label><input type="checkbox" name="services[]" value="website"> Website / Toko Online</label>
                <label><input type="checkbox" name="services[]" value="promosi"> Promosi Digital</label>
                <label><input type="checkbox" name="services[]" value="pelatihan"> Pelatihan & Pendampingan</label>
                <label><input type="checkbox" name="services[]" value="lainnya"> Lainnya</label>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="form-group">
            <label for="description">Ceritakan tentang usaha Anda*</label>
            <textarea id="description" name="description" rows="5" required></textarea>
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn-submit">Kirim Data</button>
        </div>
    </form>
</section>
@endsection
