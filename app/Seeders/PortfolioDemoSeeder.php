<?php

namespace App\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $allowed = app()->environment('testing') ? ':memory:' : database_path('p5_demo.sqlite');
        if (!app()->environment('local', 'testing') || DB::getDriverName() !== 'sqlite' || DB::getDatabaseName() !== $allowed) {
            throw new \RuntimeException('Only the isolated portfolio SQLite database is allowed.');
        }
        $password = app()->environment('testing') ? 'demo-test-only' : env('P5_DEMO_PASSWORD');
        if (!$password) {
            throw new \RuntimeException('Set P5_DEMO_PASSWORD before running the demo seeder.');
        }
        DB::transaction(function () use ($password): void {
            DB::table('users')->updateOrInsert(['email' => 'admin@example.test'], [
                'name' => 'Admin Demo', 'password' => bcrypt($password), 'role' => 'admin',
            ]);
            DB::table('setting')->updateOrInsert(['id' => 1], [
                'nama_perusahaan' => 'Ruang Stok', 'alamat_perusahaan' => 'Jalan Contoh',
                'telepon_perusahaan' => '0000', 'email_perusahaan' => 'demo@example.test',
                'tipe_nota' => 1, 'path_logo' => '/data_mekarsari/image/logo/demo.svg',
            ]);
            foreach ([1 => 'Buku', 2 => 'Alat Tulis', 3 => 'Aksesori'] as $id => $name) {
                DB::table('categories')->updateOrInsert(['id' => $id], [
                    'nama_kategori' => $name, "foto_kategori" => "demo-$id.svg",
                ]);
            }
            $products = [
                ['Jurnal titik A5', 1, 42500, 6],
                ['Buku sketsa', 1, 64000, 17],
                ['Agenda mingguan', 1, 35000, 28],
                ['Pensil mekanik', 2, 28000, 9],
                ['Pena gel hijau', 2, 13500, 34],
                ['Spidol pastel', 2, 24000, 23],
                ['Penanda halaman', 3, 9000, 4],
                ['Klip kuningan', 3, 15000, 39],
            ];
            foreach ($products as $i => [$title, $category, $price, $quantity]) {
                DB::table('products')->updateOrInsert(['kode_produk' => sprintf('P%03d', $i + 1)], [
                    'category_id' => $category, 'nama_produk' => $title,
                    'harga_produk_beli' => $price * 0.8, 'harga_produk_jual' => $price,
                    'stok_produk' => $quantity, "foto_produk" => "demo-$category.svg",
                ]);
            }
            DB::table('suppliers')->updateOrInsert(['id' => 1], [
                'nama_supplier' => 'Studio Kertas', 'alamat_supplier' => 'Jalan Contoh', 'telepon_supplier' => '0000',
            ]);
            DB::table('customers')->updateOrInsert(['kode_customer' => 'C000001'], [
                'nama_customer' => 'Kelas Seni', 'alamat_customer' => 'Jalan Contoh', 'telepon_customer' => '0000',
            ]);
        });
    }
}
