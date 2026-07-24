<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Menambahkan 'user_id' agar sistem mengizinkan ID penyelenggara disimpan
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'date',
        'location', 'price', 'stock', 'poster_path'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
        
    /**
     * Relasi ke model User.
     * Satu Event dimiliki oleh satu User (Penyelenggara).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}