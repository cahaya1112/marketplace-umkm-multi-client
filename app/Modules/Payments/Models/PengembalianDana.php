<?php

namespace App\Modules\Payments\Models;

use App\Modules\Ordering\Models\Retur;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengembalianDana extends Model
{
    protected $table = 'pengembalian_dana';

    protected $primaryKey = 'id_pengembalian';

    public $timestamps = false;

    protected $fillable = [
        'id_retur',
        'id_pembayaran',
        'jumlah_pengembalian',
        'alasan',
        'id_refund_gateway',
        'status_pengembalian',
        'payload_respons',
        'waktu_pengembalian',
    ];

    protected $casts = [
        'payload_respons' => 'array',
        'waktu_pengembalian' => 'datetime',
    ];

    public function retur(): BelongsTo
    {
        return $this->belongsTo(
            Retur::class,
            'id_retur',
            'id_retur'
        );
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(
            Pembayaran::class,
            'id_pembayaran',
            'id_pembayaran'
        );
    }
}
