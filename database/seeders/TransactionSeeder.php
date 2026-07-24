<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // account_id 1, 2, 3 correspond to the accounts from AccountSeeder
        Transaction::create(['account_id' => 1, 'type' => 'Deposit', 'amount' => 5000, 'description' => 'Initial deposit']);
        Transaction::create(['account_id' => 1, 'type' => 'Withdrawal', 'amount' => 1500, 'description' => 'ATM withdrawal']);
        Transaction::create(['account_id' => 2, 'type' => 'Deposit', 'amount' => 3000, 'description' => 'Payroll deposit']);
        Transaction::create(['account_id' => 2, 'type' => 'Withdrawal', 'amount' => 800, 'description' => 'Bills payment']);
        Transaction::create(['account_id' => 3, 'type' => 'Deposit', 'amount' => 10000, 'description' => 'Initial deposit']);
        Transaction::create(['account_id' => 3, 'type' => 'Withdrawal', 'amount' => 2500, 'description' => 'Online purchase']);
    }
}