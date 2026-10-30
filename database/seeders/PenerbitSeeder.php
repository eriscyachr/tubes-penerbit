<?php

namespace Database\Seeders;

use App\Models\Penerbit;
use Illuminate\Database\Seeder;

class PenerbitSeeder extends Seeder
{
    public function run(): void
    {
        Penerbit::create(['nama' => 'Gramedia Pustaka Utama', 'kontak' => '0812-3456-7890', 'alamat' => 'Jl. Palmerah Barat 29-37', 'wilayah' => 'Jakarta']);
        Penerbit::create(['nama' => 'Erlangga', 'kontak' => '0813-1111-2222', 'alamat' => 'Jl. H. Baping Raya 100', 'wilayah' => 'Jakarta']);
        Penerbit::create(['nama' => 'Andi Offset', 'kontak' => '0274-561881', 'alamat' => 'Jl. Beo 38-40', 'wilayah' => 'Yogyakarta']);
    }
}
