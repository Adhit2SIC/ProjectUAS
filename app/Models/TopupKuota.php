<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopupKuota extends Model
{
    use HasFactory;

    protected $table = 'topup_kuota';

    protected $fillable = [
        'kode_topup',
        'user_id',
        'jumlah_kg',
        'total_bayar',
        'metode_bayar',
        'bukti_bayar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}