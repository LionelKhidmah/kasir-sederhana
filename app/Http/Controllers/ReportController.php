<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $transactions = Transaction::with('items.product')
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at')
            ->get();

        return view('reports.daily', compact('tanggal', 'transactions'));
    }
}
