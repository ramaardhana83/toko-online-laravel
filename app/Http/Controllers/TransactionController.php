<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $product = Product::find($request->product_id);

        // Cek apakah stok cukup
        if ($request->amount > $product->stock) {
            return back()->with('error', 'Gagal! Jumlah beli melebihi stok yang tersedia.');
        }

        // Simpan Transaksi
        Transaction::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'amount' => $request->amount,
            'total_price' => $product->price * $request->amount,
        ]);

        // Kurangi stok produk
        $product->decrement('stock', $request->amount);

        return back()->with('success', 'Transaksi Berhasil!');
    }
}