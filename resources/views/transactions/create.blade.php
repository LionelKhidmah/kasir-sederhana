@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
@if ($products->isEmpty())
    <div class="alert alert-secondary">Belum ada barang dengan stok tersedia. Tambahkan barang di menu Data Barang.</div>
@else
<form method="POST" action="{{ route('transactions.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Daftar belanja</div>
                <div class="card-body">
                    <table class="table align-middle">
                        <thead><tr><th>Barang</th><th>Harga</th><th style="width:100px">Qty</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody id="rows"></tbody>
                    </table>
                    <button type="button" id="tambah" class="btn btn-outline-primary btn-sm">Tambah barang</button>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Pembayaran</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3"><span>Total</span><strong id="total">Rp 0</strong></div>
                    <div class="mb-3"><label class="form-label">Uang bayar</label><input type="number" min="0" name="bayar" id="bayar" class="form-control" required></div>
                    <div class="d-flex justify-content-between mb-3"><span>Kembali</span><strong id="kembali">Rp 0</strong></div>
                    <button class="btn btn-primary w-100" id="simpan" disabled>Simpan dan cetak struk</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
const products = @json($products);
const rows = document.getElementById('rows');
const bayar = document.getElementById('bayar');
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
let idx = 0;

function tambahBaris() {
    const i = idx++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="items[${i}][product_id]" class="form-select form-select-sm pilih" required>
            <option value="">Pilih barang</option>
            ${products.map(p => `<option value="${p.id}">${p.kode} - ${p.nama} (stok ${p.stok})</option>`).join('')}
        </select></td>
        <td class="harga">-</td>
        <td><input type="number" min="1" value="1" name="items[${i}][qty]" class="form-control form-control-sm qty" required></td>
        <td class="subtotal">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-secondary hapus">&times;</button></td>`;
    rows.appendChild(tr);
    hitung();
}

function hitung() {
    let total = 0;
    rows.querySelectorAll('tr').forEach(tr => {
        const p = products.find(x => x.id == tr.querySelector('.pilih').value);
        const qtyEl = tr.querySelector('.qty');
        const qty = parseInt(qtyEl.value) || 0;
        const sub = p ? p.harga * qty : 0;
        qtyEl.max = p ? p.stok : '';
        tr.querySelector('.harga').textContent = p ? rp(p.harga) : '-';
        tr.querySelector('.subtotal').textContent = rp(sub);
        total += sub;
    });
    const uang = parseInt(bayar.value) || 0;
    document.getElementById('total').textContent = rp(total);
    document.getElementById('kembali').textContent = rp(Math.max(uang - total, 0));
    document.getElementById('simpan').disabled = total === 0 || uang < total;
}

document.getElementById('tambah').addEventListener('click', tambahBaris);
rows.addEventListener('input', hitung);
rows.addEventListener('click', e => {
    if (e.target.closest('.hapus')) { e.target.closest('tr').remove(); hitung(); }
});
bayar.addEventListener('input', hitung);
tambahBaris();
</script>
@endif
@endsection
