<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pemesanan extends Model
{
    use HasFactory;
    protected $table = 'pemesanan';
     protected $fillable = [
        'user_id',
        'armada_id',
        'tanggal_pemesanan',
        'detail_barang',
    ];

    public function user()
    {
        return $this->belongsTo(user::class, 'user_id');
    }

    public function armada()
    {
        return $this->belongsTo(armada::class, 'armada_id');
    }
}
