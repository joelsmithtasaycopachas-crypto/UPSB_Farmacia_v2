<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardSalesExpansionSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $users = User::all();

        if ($customers->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Faltan clientes o usuarios para generar ventas.');
            return;
        }

        $numberOfSales = fake()->numberBetween(15, 30);

        for ($i = 0; $i < $numberOfSales; $i++) {
            $availableMedicines = Medicine::where('stock', '>', 0)->get();

            if ($availableMedicines->isEmpty()) {
                $this->command->warn('No quedan medicamentos con stock disponible.');
                break;
            }

            DB::transaction(function () use ($customers, $users, $availableMedicines) {
                $daysAgo = fake()->numberBetween(0, 29);
                $date = now()->subDays($daysAgo)
                    ->setTime(fake()->numberBetween(8, 20), fake()->numberBetween(0, 59));

                $sale = Sale::create([
                    'customer_id' => $customers->random()->id,
                    'user_id' => $users->random()->id,
                    'date' => $date,
                    'total' => 0,
                    'igv' => 0,
                ]);

                $selectedMedicines = $availableMedicines
                    ->random(min(fake()->numberBetween(1, 4), $availableMedicines->count()));

                $total = 0;

                foreach ($selectedMedicines as $medicine) {
                    $lockedMedicine = Medicine::lockForUpdate()->find($medicine->id);

                    if ($lockedMedicine->stock < 1) {
                        continue;
                    }

                    $amount = min(fake()->numberBetween(1, 3), $lockedMedicine->stock);
                    $subtotal = $lockedMedicine->price * $amount;

                    $sale->details()->create([
                        'medicine_id' => $lockedMedicine->id,
                        'amount' => $amount,
                        'price_unit' => $lockedMedicine->price,
                        'subtotal' => $subtotal,
                    ]);

                    $lockedMedicine->decrement('stock', $amount);
                    $total += $subtotal;
                }

                $sale->update([
                    'total' => $total,
                    'igv' => round($total * 18 / 118, 2),
                ]);
            });
        }

        $this->command->info("Se generaron aproximadamente {$numberOfSales} ventas adicionales.");
    }
}
