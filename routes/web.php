<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Models\Product;

Route::get('/dashboard', function () {
    $products = Product::all(); // Mengambil semua barang dari database
    return view('dashboard', compact('products'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\CategoryController;

Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class);
});

use App\Http\Controllers\ProductController;
Route::resource('products', ProductController::class);

use App\Http\Controllers\TransactionController;
Route::post('/checkout', [TransactionController::class, 'store'])->name('checkout');

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

Route::get('/laporan', function (Request $request) {
    // Ambil input dari user (jika kosong, default ke hari ini)
    $start_date = $request->get('start_date', date('Y-m-d'));
    $end_date = $request->get('end_date', date('Y-m-d'));

    $query = Transaction::query()
                ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);

    // Hitung Omset
    $omset = (clone $query)->sum('total_price');
    
    // Keuntungan (misal 20%)
    $keuntungan = $omset * 0.2; 

    // Barang paling laku dalam rentang tanggal tersebut
    $paling_laku = (clone $query)
        ->select('product_id', DB::raw('SUM(amount) as total'))
        ->groupBy('product_id')
        ->orderBy('total', 'desc')
        ->with('product')
        ->get();

    return view('laporan', compact('omset', 'keuntungan', 'paling_laku', 'start_date', 'end_date'));
})->name('laporan');

require __DIR__.'/auth.php';
