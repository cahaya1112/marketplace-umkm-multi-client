<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Umkm\Umkm;
use App\Modules\Ordering\Models\SubPesanan;
use LogicException;

class LedgerEntry extends Model
{
    protected $table = 'ledger_entries';

    protected $primaryKey = 'id_ledger_entry';

    public $timestamps = false;

    protected $fillable = [
        'id_ledger_jurnal',
        'kode_akun',
        'nama_akun',
        'id_umkm',
        'id_sub_pesanan',
        'debit',
        'kredit',
        'keterangan',
        'dicatat_pada',
    ];

    protected $casts = [
        'debit' => 'decimal:2',
        'kredit' => 'decimal:2',
        'id_umkm' => 'integer',
        'id_sub_pesanan' => 'integer',
        'id_ledger_jurnal' => 'integer',
        'dicatat_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException(
                'Detail ledger tidak boleh diedit.'
            );
        });

        static::deleting(function () {
            throw new LogicException(
                'Detail ledger tidak boleh dihapus.'
            );
        });
    }

    public function jurnal(): BelongsTo
    {
        return $this->belongsTo(
            LedgerJurnal::class,
            'id_ledger_jurnal',
            'id_ledger_jurnal'
        );
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(
            Umkm::class,
            'id_umkm',
            'id_umkm'
        );
    }

    public function subPesanan(): BelongsTo
    {
        return $this->belongsTo(
            SubPesanan::class,
            'id_sub_pesanan',
            'id_sub_pesanan'
        );
    }
}
