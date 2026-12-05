@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-secondary">Omzet hari ini</div><div class="stat-value">{{ $rp($omzet) }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-secondary">Transaksi hari ini</div><div class="stat-value">{{ $jumlahTransaksi }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-secondary">Jumlah barang</div><div class="stat-value">{{ $jumlahBarang }}</div>
    </div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-header">Transaksi terbaru</div>
        <table class="table mb-0">
            <thead><tr><th>No. Transaksi</th><th>Waktu</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            @forelse ($terbaru as $t)
                <tr>
                    <td><a href="{{ route('transactions.show', $t) }}" class="text-decoration-none">{{ $t->no_transaksi }}</a></td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-end">{{ $rp($t->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-secondary py-3">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-header">Stok menipis (5 atau kurang)</div>
        <table class="table mb-0">
            <thead><tr><th>Barang</th><th class="text-end">Stok</th></tr></thead>
            <tbody>
            @forelse ($stokMenipis as $p)
                <tr><td>{{ $p->nama }}</td><td class="text-end">{{ $p->stok }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center text-secondary py-3">Semua stok aman.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
