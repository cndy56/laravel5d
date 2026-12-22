<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Admin melihat semua transaksi, Kasir hanya transaksinya sendiri
    public function index(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);
        $tanggal = $request->query('tanggal');

        return view('transaksi.index', [
            'transactions' => Transaction::with('user')
                ->withSum('details', 'quantity')
                ->when(Auth::user()->role !== 'admin', fn ($query) => $query->where('user_id', Auth::id()))
                ->when($tanggal, fn ($query) => $query->whereDate('created_at', $tanggal))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'tanggal' => $tanggal,
        ]);
    }

    // Halaman struk
    public function show(Transaction $transaction)
    {
        abort_unless(Auth::user()->role === 'admin' || $transaction->user_id === Auth::id(), 403);

        return view('transaksi.struk', [
            'transaction' => $transaction->load(['details.product', 'user']),
        ]);
    }
}
