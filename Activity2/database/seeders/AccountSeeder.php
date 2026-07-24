<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        // customer_id 1, 2, 3 correspond to Juan, Maria, Pedro from CustomerSeeder
        Account::create(['customer_id' => 1, 'account_number' => '1001', 'account_type' => 'Savings', 'balance' => 15000]);
        Account::create(['customer_id' => 2, 'account_number' => '1002', 'account_type' => 'Checking', 'balance' => 8500]);
        Account::create(['customer_id' => 3, 'account_number' => '1003', 'account_type' => 'Savings', 'balance' => 22000]);
    }
}