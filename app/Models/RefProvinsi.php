<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefProvinsi extends Model
{
    use HasFactory;

    protected $table = 'ref_provinsi';
    public $timestamps = false;

    protected $fillable = [
        'name'
    ];

    // Relasi ke kota
    public function kota()
    {
        return $this->hasMany(RefKota::class, 'provinsi_id');
    }

    // Relasi ke reservasi
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'provinsi_id');
    }
}