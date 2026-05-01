<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $transactions = [
            ['appointment_id' => 1, 'total_amount' => 150.00, 'amount_paid' => 150.00, 'balance' => 0.00, 'status' => 'paid'],
            ['appointment_id' => 2, 'total_amount' => 100.00, 'amount_paid' => 60.00, 'balance' => 40.00, 'status' => 'partial'],
            ['appointment_id' => 3, 'total_amount' => 80.00, 'amount_paid' => 0.00, 'balance' => 80.00, 'status' => 'unpaid'],
            ['appointment_id' => 5, 'total_amount' => 50.00, 'amount_paid' => 50.00, 'balance' => 0.00, 'status' => 'paid'],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
