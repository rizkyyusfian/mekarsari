<?php

use App\Seeders\PortfolioDemoSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PortfolioDemoSeeder::class);
    }
}
