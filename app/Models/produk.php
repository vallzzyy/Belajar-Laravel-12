<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    // inisialiasi tabel produk 
    protected $table = 'tb_produk';

    // inisialiasi primary key di dalam table 
    protected $primaryKey = 'id_produk';

    // inisialiasi data yang dapat di isi
    // protected $fillable = ['nama_produk','harga','stok'];
    // inisialiasi data yang tidak boleh di isi
    protected $guarded = ['id_produk'];
}