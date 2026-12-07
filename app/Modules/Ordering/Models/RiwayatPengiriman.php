<?php

namespace App\Modules\Ordering\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengiriman extends Model
{
    protected $table = 'riwayat_pengiriman';

    protected $primaryKey = 'id_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'id_sub_pesanan',
        'status_pengiriman',
        'keterangan',
        'lokasi',
        'waktu_status',
        'sumber_data',
    ];

    protected $casts = [
        'waktu_status' => 'datetime',
    ];

    public function subPesanan(): BelongsTo
    {
        return $this->belongsTo(
            SubPesanan::class,
            'id_sub_pesanan',
            'id_sub_pesanan'
        );
    }
}

