<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('setting')->insert([
            'id' => 1,
            'nama_perusahaan' => 'UD. Mekar Sari',
            'alamat_perusahaan' => 'Jl. Prof. Dr. Ida Bagus Mantra No. 234, Ketewel, Kecamatan Sukawati Kabupaten Gianyar, Bali',
            'telepon_perusahaan' => '+62-812-3672-0768',
            'email_perusahaan' => 'w.suaka@gmail.com',
            'tipe_nota' => 1, // Nota kecil
            'diskon' => 0,
            'path_logo' => '/data_mekarsari/image/logo/logo.jpeg',
        ]);
    }
}
