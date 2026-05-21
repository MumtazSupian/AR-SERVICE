<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArTransaction extends Model
{
    protected $fillable = [
        'nama_konsumen',
        'tgl_bukti_1',
        'no_bukti_1',
        'saldo_awal',
        'mutasi_debet',
        'mutasi_kredit',
        'tgl_bukti_2',
        'no_bukti_2',
        'saldo_akhir',
        'keterangan',
        'no_polisi',
        'no_polis',
        'spk_asuransi'
    ];

    protected $casts = [
        'tgl_bukti_1' => 'date',
        'tgl_bukti_2' => 'date',
        'saldo_awal' => 'decimal:2',
        'mutasi_debet' => 'decimal:2',
        'mutasi_kredit' => 'decimal:2',
        'saldo_akhir' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($transaction) {
            $transaction->saldo_akhir = ($transaction->saldo_awal ?? 0.00) 
                + ($transaction->mutasi_debet ?? 0.00) 
                - ($transaction->mutasi_kredit ?? 0.00);
        });
    }
}
