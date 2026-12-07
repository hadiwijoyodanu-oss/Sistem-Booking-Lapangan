<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lapangan; // Baris ini wajib ditambahkan

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        Lapangan::insert([
            ['nama_lapangan' => 'Badminton 1', 'jenis' => 'Badminton', 'harga_per_jam' => 50000],
            ['nama_lapangan' => 'Badminton 2', 'jenis' => 'Badminton', 'harga_per_jam' => 50000],
            ['nama_lapangan' => 'Futsal 1', 'jenis' => 'Futsal', 'harga_per_jam' => 100000],
            ['nama_lapangan' => 'Futsal 2', 'jenis' => 'Futsal', 'harga_per_jam' => 100000],
        ]);
    }
}