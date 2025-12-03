<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Alfandy',
                'email' => 'alfandy@mail.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Mery',
                'email' => 'mery@mail.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Danang',
                'email' => 'danang@mail.com',
                'password' => Hash::make('password'),
            ],
        ]);

        Transaction::insert([
            [
                'marketing_id' => 1,
                'transaction_number' => 'TRX001',
                'date' => '2023-05-22',
                'cargo_fee' => 25000,
                'total_balance' => 3000000,
                'grand_total' => 3025000
            ],
            [
                'marketing_id' => 3,
                'transaction_number' => 'TRX002',
                'date' => '2023-05-22',
                'cargo_fee' => 25000,
                'total_balance' => 320000,
                'grand_total' => 345000
            ],
            [
                'marketing_id' => 1,
                'transaction_number' => 'TRX003',
                'date' => '2023-05-22',
                'cargo_fee' => 0,
                'total_balance' => 65000000,
                'grand_total' => 65000000
            ],
            [
                'marketing_id' => 1,
                'transaction_number' => 'TRX004',
                'date' => '2023-05-23',
                'cargo_fee' => 10000,
                'total_balance' => 70000000,
                'grand_total' => 70010000
            ],
            [
                'marketing_id' => 2,
                'transaction_number' => 'TRX005',
                'date' => '2023-05-23',
                'cargo_fee' => 10000,
                'total_balance' => 80000000,
                'grand_total' => 80010000
            ],
            [
                'marketing_id' => 3,
                'transaction_number' => 'TRX006',
                'date' => '2023-05-23',
                'cargo_fee' => 12000,
                'total_balance' => 44000000,
                'grand_total' => 44012000
            ],
            [
                'marketing_id' => 1,
                'transaction_number' => 'TRX007',
                'date' => '2023-06-01',
                'cargo_fee' => 0,
                'total_balance' => 75000000,
                'grand_total' => 75000000
            ],
            [
                'marketing_id' => 2,
                'transaction_number' => 'TRX008',
                'date' => '2023-06-02',
                'cargo_fee' => 0,
                'total_balance' => 85000000,
                'grand_total' => 85000000
            ],
            [
                'marketing_id' => 2,
                'transaction_number' => 'TRX009',
                'date' => '2023-06-01',
                'cargo_fee' => 0,
                'total_balance' => 175000000,
                'grand_total' => 175000000
            ],
            [
                'marketing_id' => 3,
                'transaction_number' => 'TRX010',
                'date' => '2023-06-01',
                'cargo_fee' => 0,
                'total_balance' => 75000000,
                'grand_total' => 75000000
            ],
            [
                'marketing_id' => 2,
                'transaction_number' => 'TRX011',
                'date' => '2023-06-01',
                'cargo_fee' => 0,
                'total_balance' => 750020000,
                'grand_total' => 750020000
            ],
            [
                'marketing_id' => 3,
                'transaction_number' => 'TRX012',
                'date' => '2023-06-01',
                'cargo_fee' => 0,
                'total_balance' => 130000000,
                'grand_total' => 120000000
            ],
        ]);
    }
}
