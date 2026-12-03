<?php

namespace App\Modules\Catalog;

use App\Concerns\DicatatAuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanCustom extends Model
{
    use DicatatAuditLog;

    protected $table = 'permintaan_custom';
    protected $primaryKey = 'id_custom';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna', 'id_produk', 'id_keranjang_item',
        'spesifikasi', 'harga_custom', 'berat_gram', 'status_custom', 'catatan_umkm',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }

    // Berat acuan ongkir: berat custom kalau ditetapkan UMKM, kalau tidak berat standar produk.
    public function getBeratEfektifAttribute(): ?int
    {
        if ($this->berat_gram !== null) {
            return (int) $this->berat_gram;
        }

        return $this->produk ? (int) $this->produk->berat_gram : null;
    }
}