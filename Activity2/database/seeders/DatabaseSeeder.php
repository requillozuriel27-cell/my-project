<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters: accounts need customers to exist first,
        // and transactions need accounts to exist first.
        $this->call([
            CustomerSeeder::class,
            AccountSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}