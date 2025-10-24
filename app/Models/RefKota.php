<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefKota extends Model
{
    use HasFactory;

    protected $table = 'ref_kota';
    public $timestamps = false;

    protected $fillable = [
        'provinsi_id',
        'is_city',
        'name'
    ];

    // Relasi ke provinsi
    public function provinsi()
    {
        return $this->belongsTo(RefProvinsi::class, 'provinsi_id');
    }

    // Relasi ke reservasi
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'kota_id');
    }
}