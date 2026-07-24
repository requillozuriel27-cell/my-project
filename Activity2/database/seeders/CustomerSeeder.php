<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create(['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com', 'phone' => '09171234567', 'address' => 'Danao, Bohol']);
        Customer::create(['name' => 'Maria Santos', 'email' => 'maria@example.com', 'phone' => '09181234567', 'address' => 'Tagbilaran City']);
        Customer::create(['name' => 'Pedro Reyes', 'email' => 'pedro@example.com', 'phone' => '09191234567', 'address' => 'Loon, Bohol']);
    }
}