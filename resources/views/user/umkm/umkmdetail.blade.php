<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail UMKM - Desa Jubung</title>

  {{-- Google Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('css/user/umkm/umkmdetail.css') }}">
</head>
<body>

  <main class="umkm-detail">
    <!-- Bagian Gambar + Judul -->
    <div class="umkm-left">
      <h1 class="umkm-title">UMKM Mochi Manis</h1>

      <div class="slider">
        <div class="slides">
          <img src="https://via.placeholder.com/400x300/FFC0CB/000000?text=Mochi+1" alt="Mochi 1">
          <img src="https://via.placeholder.com/400x300/FFD580/000000?text=Mochi+2" alt="Mochi 2">
          <img src="https://via.placeholder.com/400x300/98FB98/000000?text=Mochi+3" alt="Mochi 3">
        </div>
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
      </div>
    </div>

    <!-- Bagian Deskripsi -->
    <div class="umkm-right">
      <p>
        Mochi Manis adalah UMKM lokal yang memproduksi kue mochi dengan rasa autentik.
        Menggunakan bahan alami tanpa pengawet, menghadirkan kelembutan dalam setiap gigitan.
      </p>
      <p>
        Varian rasa: kacang tanah, cokelat, keju, strawberry, matcha, dan banyak lagi.
        Harga terjangkau dengan kualitas premium.
      </p>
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
            <tr><th>Telepon:</th><td>0812-3456-7890</td></tr>
            <tr><th>Email:</th><td>umkm@email.com</td></tr>
          </table>
        </div>
      </div>

      <!-- ALAMAT -->
      <div class="accordion-item">
        <button class="accordion-header">ALAMAT</button>
        <div class="accordion-content">
          <table>
            <tr><th>Alamat:</th><td>Jl. Raya Jubung No. 12, Desa Jubung, Jawa Timur</td></tr>
          </table>
        </div>
      </div>
    </div>

    <!-- Google Maps -->
    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3950.303970010792!2d112.707351!3d-7.958933"
        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
      </iframe>
    </div>
  </section>

  <!-- TARUH SCRIPT DI SINI -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const items = document.querySelectorAll(".accordion-item");

      items.forEach(item => {
        const header = item.querySelector(".accordion-header");

        header.addEventListener("click", () => {
          // Tutup semua item lain
          items.forEach(i => {
            if (i !== item) i.classList.remove("active");
          });

          // Toggle yang diklik
          item.classList.toggle("active");
        });
      });
    });
  </script>

</body>
</html>
