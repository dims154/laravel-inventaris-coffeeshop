<?php

namespace App\Models;

use App\Models\TransaksiStok;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'satuan',
        'stok',
        'stok_minimum',
    ];

    public function transaksiStoks()
    {
        return $this->hasMany(TransaksiStok::class);
    }
}
