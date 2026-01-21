<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    // Tambahkan baris ini
    protected $fillable = [
        'user_id',
        'total_harga', 
        'status',
        // Tambahkan kolom lain di tabel orders (jika ada, misal 'address', 'payment_method')
    ];

    // Relasi ke User (Customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}