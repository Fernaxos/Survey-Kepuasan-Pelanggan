<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [

        'user_id',

        'promo',
        'pelayanan',
        'kebersihan',
        'ketersediaan_barang',
        'pengalaman_belanja',
        'kritik_saran'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}