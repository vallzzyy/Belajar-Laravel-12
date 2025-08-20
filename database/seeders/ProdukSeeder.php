<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // query untuk menambahkan data
        DB::table('tb_produk')->insert([
            [
                'nama_produk'=>'Asus TUF Gaming',
                'harga'=>12500,
                'deskripsi_produk'=>'ini adalah deskripsi dummy',
                'kategori_id'=>'2',
                'created_at'=>now()

            ],[
                'nama_produk'=>'Acer Aspire',
                'harga'=>8000,
                'deskripsi_produk'=>'ini adalah deskripsi dummy',
                'kategori_id'=>'2',
                'created_at'=>now()

            ],[
                'nama_produk'=>'Lenovo Thinkpad',
                'harga'=>6800,
                'deskripsi_produk'=>'ini adalah deskripsi dummy',
                'kategori_id'=>'2',
                'created_at'=>now()
            ]
        ]);
    }
}
