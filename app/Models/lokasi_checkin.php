<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lokasi_checkin extends Model
{
    use HasFactory;
    protected $table = 'lokasi_checkin';
     protected $fillable = [
        'armada_id',
        'driver_id',
        'latitude',
        'longitude',
    ];

    public function armada()
    {
        return $this->belongsTo(armada::class, 'armada_id');
    }

    public function driver()
    {
        return $this->belongsTo(user::class, 'driver_id');
    }
}
