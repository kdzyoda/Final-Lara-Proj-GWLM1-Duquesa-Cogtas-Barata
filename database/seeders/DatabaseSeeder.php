<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OrganizationSeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            BranchStockSeeder::class,
            OperationsSeeder::class,
            ShiftSeeder::class,
            TransactionNoteSeeder::class,
        ]);
    }
}
