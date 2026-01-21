<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'detail_pesanan',
        'total_harga',
        'status',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

