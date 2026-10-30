<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    // Nama tabel disamakan dengan tabel di db_penerbit.sql (bukan "penerbits")
    protected $table = 'penerbit';

    // Kolom yang boleh diisi lewat create() / update()
    protected $fillable = ['nama', 'kontak', 'alamat', 'wilayah'];
}
