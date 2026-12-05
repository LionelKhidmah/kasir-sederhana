@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')

<div class="card mb-3">
    <div class="card-header">Tambah barang</div>
    <div class="card-body">
        <form method="POST" action="{{ route('products.store') }}" class="row g-2">
            @csrf
            <div class="col-md-2"><input name="kode" class="form-control" placeholder="Kode" value="{{ old('kode') }}" required></div>
            <div class="col-md-4"><input name="nama" class="form-control" placeholder="Nama barang" value="{{ old('nama') }}" required></div>
            <div class="col-md-2"><input name="harga" type="number" min="0" class="form-control" placeholder="Harga" value="{{ old('harga') }}" required></div>
            <div class="col-md-2"><input name="stok" type="number" min="0" class="form-control" placeholder="Stok" value="{{ old('stok') }}" required></div>
            <div class="col-md-2 d-grid"><button class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar barang</div>
    <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead><tr><th>Kode</th><th>Nama</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $p)
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->nama }}</td>
                <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td class="text-end">{{ $p->stok }}</td>
                <td class="text-end">
                    <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-secondary">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada barang. Tambahkan lewat form di atas.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
