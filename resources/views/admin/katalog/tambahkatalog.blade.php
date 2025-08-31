@extends('admin.partials.sidebar')

@section('title', 'Tambah Katalog')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin/katalog/tambahkatalog.css') }}">
@endsection

@section('content')
<div class="tambahkatalog-container">
    <div class="header">
        <a href="{{ url('/admin/katalog') }}" class="btn btn-back">⬅ Kembali</a>
        <button class="btn btn-add" id="tambahProduk">+ Tambah Produk</button>
    </div>

    <h2>Tambah Katalog</h2>

    <form action="{{ url('/admin/katalog/store') }}" method="POST">
        @csrf
        <div id="produkWrapper">
            <div class="produk-item">
                <h3>Produk 1</h3>
                <input type="text" name="produk[0][nama]" placeholder="Nama Produk" required>
                <input type="number" name="produk[0][harga]" placeholder="Harga" required>
                <textarea name="produk[0][deskripsi]" placeholder="Deskripsi"></textarea>
            </div>
        </div>
        <button type="submit" class="btn submit">✅ Simpan</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('tambahProduk').addEventListener('click', function () {
    const wrapper = document.getElementById('produkWrapper');
    const index = wrapper.children.length;

    const produkDiv = document.createElement('div');
    produkDiv.classList.add('produk-item');
    produkDiv.innerHTML = `
        <h3>Produk ${index + 1}</h3>
        <input type="text" name="produk[${index}][nama]" placeholder="Nama Produk" required>
        <input type="number" name="produk[${index}][harga]" placeholder="Harga" required>
        <textarea name="produk[${index}][deskripsi]" placeholder="Deskripsi"></textarea>
    `;
    wrapper.appendChild(produkDiv);
});
</script>
@endsection
