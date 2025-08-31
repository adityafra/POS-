<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = [
        'sku',
        'nama_produk',
        'harga_jual',
        'harga_beli',
        'stok',
        'stok_minimal',
        'is_active',
        'kategori_id',
    ];

    public static function nomorsku()
    {
        //SKU-00001
        $prefix = 'SKU-';
        $max = self::max('id');
        $sku = $prefix . str_pad($max + 1, 5, '0', STR_PAD_LEFT);
        return $sku;
    }
}
