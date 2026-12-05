<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Transaction::whereDate('created_at', today());

        return view('dashboard', [
            'omzet' => (clone $hariIni)->sum('total'),
            'jumlahTransaksi' => (clone $hariIni)->count(),
            'jumlahBarang' => Product::count(),
            'stokMenipis' => Product::where('stok', '<=', 5)->orderBy('stok')->get(),
            'terbaru' => Transaction::latest()->take(5)->get(),
        ]);
    }
}
