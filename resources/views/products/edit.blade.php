@extends('layouts.app')
@section('title', 'Ubah Barang')
@section('content')
<div class="card" style="max-width:560px">
    <div class="card-body">
        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label">Kode</label><input name="kode" class="form-control" value="{{ old('kode', $product->kode) }}" required></div>
            <div class="mb-3"><label class="form-label">Nama barang</label><input name="nama" class="form-control" value="{{ old('nama', $product->nama) }}" required></div>
            <div class="mb-3"><label class="form-label">Harga</label><input name="harga" type="number" min="0" class="form-control" value="{{ old('harga', $product->harga) }}" required></div>
            <div class="mb-3"><label class="form-label">Stok</label><input name="stok" type="number" min="0" class="form-control" value="{{ old('stok', $product->stok) }}" required></div>
            <button class="btn btn-primary">Simpan perubahan</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
