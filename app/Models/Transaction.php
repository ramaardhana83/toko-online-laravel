<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Kolom yang boleh diisi (sesuai tabel database kita sebelumnya)
    protected $fillable = ['user_id', 'product_id', 'amount', 'total_price'];

    // Relasi: Transaksi ini milik siapa?
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi: Transaksi ini membeli produk apa?
    public function product() {
        return $this->belongsTo(Product::class);
    }
}