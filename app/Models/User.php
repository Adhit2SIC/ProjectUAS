<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'alamat',
        'password',
        'peran',
        'sisa_kuota_kg',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sisa_kuota_kg' => 'decimal:2',
        ];
    }

    public function transaksi()
{
    return $this->hasMany(Transaksi::class, 'user_id');
}
}
