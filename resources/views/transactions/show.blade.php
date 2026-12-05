@extends('layouts.app')
@section('title', 'Struk Pembelian')
@section('content')
@php $f = fn($n) => number_format($n, 0, ',', '.'); @endphp
<div class="mx-auto" style="max-width:380px">
    <div class="card"><div class="card-body" style="font-family:'Courier New',monospace">
        <div class="text-center mb-2"><strong>TOKO KASIR SEDERHANA</strong><br>Jl. Contoh No. 1</div>
        <hr class="my-2">
        <div>No  : {{ $transaction->no_transaksi }}</div>
        <div>Tgl : {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <hr class="my-2">
        @foreach ($transaction->items as $item)
            <div>{{ $item->product->nama }}</div>
            <div class="d-flex justify-content-between mb-1">
                <span>{{ $item->qty }} x {{ $f($item->harga) }}</span><span>{{ $f($item->subtotal) }}</span>
            </div>
        @endforeach
        <hr class="my-2">
        <div class="d-flex justify-content-between"><strong>TOTAL</strong><strong>{{ $f($transaction->total) }}</strong></div>
        <div class="d-flex justify-content-between"><span>BAYAR</span><span>{{ $f($transaction->bayar) }}</span></div>
        <div class="d-flex justify-content-between"><span>KEMBALI</span><span>{{ $f($transaction->kembali) }}</span></div>
        <hr class="my-2">
        <div class="text-center">Terima kasih</div>
    </div></div>
    <div class="d-flex gap-2 mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary flex-fill">Cetak struk</button>
        <a href="{{ route('transactions.create') }}" class="btn btn-outline-secondary flex-fill">Transaksi baru</a>
    </div>
</div>
@endsection
