<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function create()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama')->get(['id', 'kode', 'nama', 'harga', 'stok']);

        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'bayar' => 'required|integer|min:0',
        ]);

        $transaction = DB::transaction(function () use ($request) {
            $total = 0;
            $rows = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama} tidak cukup (sisa {$product->stok}).",
                    ]);
                }

                $subtotal = $product->harga * $item['qty'];
                $total += $subtotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga' => $product->harga,
                    'subtotal' => $subtotal,
                ];
                $product->decrement('stok', $item['qty']);
            }

            if ($request->bayar < $total) {
                throw ValidationException::withMessages(['bayar' => 'Uang bayar kurang dari total belanja.']);
            }

            $transaction = Transaction::create([
                'no_transaksi' => 'TRX' . now()->format('YmdHis'),
                'total' => $total,
                'bayar' => $request->bayar,
                'kembali' => $request->bayar - $total,
            ]);
            $transaction->items()->createMany($rows);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');

        return view('transactions.show', compact('transaction'));
    }
}
