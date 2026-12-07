<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $fillable = [
        'cabang_id',
        'nama_lapangan',
        'harga_per_jam',
        'status',
        'foto',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}