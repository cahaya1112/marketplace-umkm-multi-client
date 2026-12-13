<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Ordering\Models\SubPesanan;
use LogicException;

class LedgerJurnal extends Model
{
    protected $table = 'ledger_jurnals';

    protected $primaryKey = 'id_ledger_jurnal';

    public $timestamps = false;

    protected $fillable = [
        'kode_jurnal',
        'jenis_transaksi',
        'sumber_tipe',
        'sumber_id',
        'kunci_idempotensi',
        'id_sub_pesanan',
        'id_pengguna',
        'keterangan',
        'dicatat_pada',
    ];

    protected $casts = [
        'dicatat_pada' => 'datetime',
        'sumber_id' => 'integer',
        'id_sub_pesanan' => 'integer',
        'id_pengguna' => 'integer',
    ];

    // Proteksi tambahan pada level Eloquent.
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException(
                'Jurnal ledger tidak boleh diedit. Buat jurnal koreksi.'
            );
        });

        static::deleting(function () {
            throw new LogicException(
                'Jurnal ledger tidak boleh dihapus.'
            );
        });
    }

    public function entries(): HasMany
    {
        return $this->hasMany(
            LedgerEntry::class,
            'id_ledger_jurnal',
            'id_ledger_jurnal'
        );
    }

    public function subPesanan()
    {
        return $this->belongsTo(
            SubPesanan::class,
            'id_sub_pesanan',
            'id_sub_pesanan'
        );
    }
}
