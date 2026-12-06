<?php

namespace App\Modules\Ordering\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Retur extends Model
{
    protected $table = 'retur';

    protected $primaryKey = 'id_retur';

    public $timestamps = false;

    protected $fillable = [
        'id_detail_pesanan',
        'jumlah',
        'alasan',
        'jenis_retur',
        'status_retur',
        'bukti_gambar',
        'kurir_retur',
        'nomor_resi_retur',
        'kurir_barang_pengganti',
        'nomor_resi_barang_pengganti',
        'catatan_umkm',
        'waktu_diajukan',
    ];

    protected $casts = [
        'waktu_diajukan' => 'datetime',
    ];

    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPesanan::class,
            'id_detail_pesanan',
            'id_detail_pesanan'
        );
    }

    public function pengembalianDana(): HasMany
    {
        return $this->hasMany(
            \App\Modules\Payments\Models\PengembalianDana::class,
            'id_retur',
            'id_retur'
        );
    }
}
