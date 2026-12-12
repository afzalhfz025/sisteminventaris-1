<?php

namespace App\Models;

use Database\Factories\LokasiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    /** @use HasFactory<LokasiFactory> */
    use HasFactory;

    protected $table = 'lokasis';

    protected $fillable = [
        'nama_lokasi',
        'keterangan',
    ];

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'lokasi', 'nama_lokasi');
    }
}
