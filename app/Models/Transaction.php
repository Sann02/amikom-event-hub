<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $guarded = ['id']; // Membuka izin agar data transaksi bisa disimpan ke database

    /**
     * Relasi ke tabel events
     * Satu transaksi berkaitan dengan satu event
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relasi ke tabel users (pembeli)
     * Satu transaksi dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}