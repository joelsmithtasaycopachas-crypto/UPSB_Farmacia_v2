<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class PharmacyCatalogExpansionSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Analgésicos' => 'Medicamentos para alivio y tratamiento del dolor',
            'Antibióticos' => 'Medicamentos para el tratamiento de infecciones bacterianas',
            'Antiinflamatorios' => 'Medicamentos para reducir inflamación y dolor',
            'Antialérgicos' => 'Medicamentos para alergias y reacciones alérgicas',
            'Antigripales' => 'Medicamentos para síntomas de resfrío y gripe',
            'Gastrointestinales' => 'Medicamentos para malestar digestivo y estomacal',
            'Vitaminas y suplementos' => 'Complementos nutricionales y vitaminas',
            'Dermatológicos' => 'Productos para cuidado y tratamiento de la piel',
            'Cuidado infantil' => 'Medicamentos y productos para bebés y niños',
            'Primeros auxilios' => 'Material y soluciones para atención inicial',
            'Equipos médicos' => 'Equipos, accesorios e instrumentos médicos',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $customers = [
            ['María Fernanda López Díaz', '71024561', '987124563', 28],
            ['José Luis Ramírez Torres', '48159236', '956874123', 45],
            ['Ana Sofía Vargas Córdova', '75201348', '978541236', 23],
            ['Carlos Alberto Huamán Ruiz', '42631857', '945781263', 52],
            ['Lucía Beatriz Rojas Silva', '70458921', '921478563', 35],
            ['Miguel Ángel Chávez León', '46812075', '954128763', 61],
            ['Valeria Nicole Paredes Gómez', '73105842', '976512348', 19],
            ['Pedro Julián Flores Mendoza', '40987651', '943216578', 67],
            ['Daniela Inés Castro Núñez', '72651389', '987451263', 31],
            ['Raúl Sebastián Miranda Vega', '45872316', '954367812', 39],
            ['Camila Andrea Soto Quiroz', '71894526', '976843215', 26],
            ['Fernando José Medina Prado', '47321859', '932178546', 58],
            ['Gabriela Rocío Salazar Peña', '72546913', '981547623', 34],
            ['Víctor Hugo Navarro Campos', '41275896', '945632178', 71],
            ['Paola Mariana Guzmán Ramos', '73915842', '978216543', 22],
            ['Ricardo Andrés Molina Vega', '45697128', '956321478', 48],
            ['Alejandra Pilar Herrera Dávila', '71863245', '974581326', 29],
            ['Óscar Eduardo Valdez Ortiz', '48751236', '942175638', 64],
            ['Jimena Sofía Ibarra Montoya', '72418365', '981263574', 20],
            ['Enrique Manuel Zárate Cárdenas', '43987512', '951478263', 55],
            ['Natalia Alejandra Figueroa Luna', '73518429', '978542163', 33],
            ['Luis Hernán Acosta Romero', '46185297', '943578126', 42],
            ['Claudia Mercedes Reyes Tapia', '72145938', '986123754', 47],
            ['Hugo Sebastián Palma Aguilar', '49518362', '957412638', 60],
            ['Rosa Elena Villanueva Paz', '73841256', '979856412', 38],
        ];

        foreach ($customers as [$name, $dni, $phone, $age]) {
            Customer::updateOrCreate(
                ['dni' => $dni],
                ['name' => $name, 'phone' => $phone, 'age' => $age]
            );
        }

        $medicines = [
            'Analgésicos' => [
                ['Paracetamol 500 mg x 20 tabletas', 5.50, 180],
                ['Ibuprofeno 600 mg x 10 tabletas', 7.80, 120],
                ['Diclofenaco 50 mg x 20 tabletas', 6.40, 4],
            ],
            'Antibióticos' => [
                ['Amoxicilina 500 mg x 21 cápsulas', 12.90, 95],
                ['Azitromicina 500 mg x 3 tabletas', 10.50, 70],
                ['Ceftriaxona 1 g inyectable', 18.80, 3],
            ],
            'Antiinflamatorios' => [
                ['Naproxeno 275 mg x 10 tabletas', 8.20, 110],
                ['Ketorolaco 10 mg x 10 tabletas', 9.50, 55],
                ['Prednisona 5 mg x 20 tabletas', 11.30, 4],
            ],
            'Antialérgicos' => [
                ['Loratadina 10 mg x 10 tabletas', 4.20, 140],
                ['Cetirizina 10 mg x 10 tabletas', 5.60, 125],
                ['Desloratadina jarabe 100 ml', 16.90, 42],
            ],
            'Antigripales' => [
                ['Panadol Antigripal NF x 12 tabletas', 10.90, 160],
                ['Jarabe antigripal 120 ml', 15.50, 48],
                ['Nastizol Cápsulas x 10', 13.80, 2],
            ],
            'Gastrointestinales' => [
                ['Omeprazol 20 mg x 14 cápsulas', 8.90, 145],
                ['Ranitidina 150 mg x 20 tabletas', 7.40, 65],
                ['Sales de rehidratación oral x 10 sobres', 9.80, 4],
            ],
            'Vitaminas y suplementos' => [
                ['Vitamina C 1000 mg x 20 tabletas efervescentes', 14.50, 130],
                ['Complejo B x 30 cápsulas', 18.90, 92],
                ['Calcio 600 mg + Vitamina D x 30 tabletas', 26.50, 58],
            ],
            'Dermatológicos' => [
                ['Protector solar FPS 60 90 ml', 42.90, 75],
                ['Hidrocortisona crema 1% 20 g', 10.80, 85],
                ['Clotrimazol crema 1% 30 g', 9.90, 68],
            ],
            'Cuidado infantil' => [
                ['Acetaminofén infantil jarabe 120 ml', 12.50, 60],
                ['Termómetro digital infantil', 18.90, 35],
                ['Cera para oídos gotas pediátricas', 22.50, 3],
            ],
            'Primeros auxilios' => [
                ['Alcohol isopropílico 250 ml', 6.80, 115],
                ['Vendas elásticas 10 cm', 5.50, 90],
                ['Agua oxigenada 240 ml', 4.90, 72],
            ],
            'Equipos médicos' => [
                ['Medidor de presión digital', 89.90, 25],
                ['Oxímetro de pulso', 65.00, 18],
                ['Nebulizador compacto', 129.90, 8],
            ],
        ];

        foreach ($medicines as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($items as [$name, $price, $stock]) {
                Medicine::updateOrCreate(
                    ['name' => $name],
                    ['category_id' => $category->id, 'price' => $price, 'stock' => $stock]
                );
            }
        }

        $this->command->info('Catálogo ampliado: categorías, clientes y medicamentos actualizados.');
    }
}
