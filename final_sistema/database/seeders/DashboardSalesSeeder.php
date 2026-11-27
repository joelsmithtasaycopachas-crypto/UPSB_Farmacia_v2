<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardSalesSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $users = User::all();
        $medicines = Medicine::where('stock', '>', 0)->get();

        if ($customers->isEmpty() || $users->isEmpty() || $medicines->isEmpty()) {
            $this->command->warn('Faltan clientes, usuarios o medicamentos con stock.');
            return;
        }

        $dates = [
            now()->setTime(8, 15),
            now()->setTime(10, 30),
            now()->setTime(12, 45),
            now()->setTime(15, 20),
            now()->setTime(18, 10),
            now()->subDays(1)->setTime(9, 20),
            now()->subDays(2)->setTime(11, 10),
            now()->subDays(3)->setTime(16, 40),
            now()->subDays(4)->setTime(13, 25),
            now()->subDays(5)->setTime(17, 35),
            now()->startOfMonth()->addDays(3)->setTime(10, 0),
            now()->startOfMonth()->addDays(7)->setTime(14, 30),
            now()->startOfMonth()->addDays(10)->setTime(11, 45),
            now()->startOfMonth()->addDays(14)->setTime(18, 15),
            now()->startOfMonth()->addDays(18)->setTime(9, 50),
            now()->subMonth()->startOfMonth()->addDays(2)->setTime(10, 15),
            now()->subMonth()->startOfMonth()->addDays(6)->setTime(12, 20),
            now()->subMonth()->startOfMonth()->addDays(11)->setTime(15, 10),
            now()->subMonth()->startOfMonth()->addDays(16)->setTime(17, 40),
            now()->subMonth()->startOfMonth()->addDays(20)->setTime(19, 5),
        ];

        foreach ($dates as $date) {
            DB::transaction(function () use ($customers, $users, $medicines, $date) {
                $sale = Sale::create([
                    'customer_id' => $customers->random()->id,
                    'user_id' => $users->random()->id,
                    'date' => $date,
                    'total' => 0,
                    'igv' => 0,
                ]);

                $selectedMedicines = $medicines->random(min(fake()->numberBetween(1, 3), $medicines->count()));
                $total = 0;

                foreach ($selectedMedicines as $medicine) {
                    $amount = min(fake()->numberBetween(1, 3), $medicine->stock);
                    $subtotal = $medicine->price * $amount;

                    $sale->details()->create([
                        'medicine_id' => $medicine->id,
                        'amount' => $amount,
                        'price_unit' => $medicine->price,
                        'subtotal' => $subtotal,
                    ]);

                    $medicine->decrement('stock', $amount);
                    $total += $subtotal;
                }

                $sale->update([
                    'total' => $total,
                    'igv' => round($total * 18 / 118, 2),
                ]);
            });
        }

        $this->command->info('Se generaron 20 ventas de prueba para el dashboard.');
    }
}
