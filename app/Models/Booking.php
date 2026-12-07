<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = [];

    // Tambahkan baris ini agar sistem mengenali lapangan yang dipesan
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }
}