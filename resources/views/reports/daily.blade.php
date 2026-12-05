@extends('layouts.app')
@section('title', 'Laporan Harian')
@section('content')
<form method="GET" class="row g-2 mb-3 no-print" style="max-width:420px">
    <div class="col"><input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
    <div class="col-auto"><button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak</button></div>
</form>

<div class="card">
    <div class="card-header">Transaksi tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</div>
    <div class="table-responsive">
    <table class="table mb-0 align-middle">
        <thead><tr><th>No. Transaksi</th><th>Jam</th><th>Barang</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @forelse ($transactions as $t)
            <tr>
                <td>{{ $t->no_transaksi }}</td>
                <td>{{ $t->created_at->format('H:i') }}</td>
                <td>@foreach ($t->items as $i){{ $i->product->nama }} ({{ $i->qty }}){{ $loop->last ? '' : ', ' }}@endforeach</td>
                <td class="text-end">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-secondary py-3">Tidak ada transaksi pada tanggal ini.</td></tr>
        @endforelse
        </tbody>
        @if ($transactions->count())
        <tfoot>
            <tr><th colspan="3">Jumlah transaksi: {{ $transactions->count() }}. Total omzet:</th><th class="text-end">Rp {{ number_format($transactions->sum('total'), 0, ',', '.') }}</th></tr>
        </tfoot>
        @endif
    </table>
    </div>
</div>
@endsection
