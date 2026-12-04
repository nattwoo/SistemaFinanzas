<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use App\Enums\TransactionType;
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Gastos
            ['Alimentación', 'expense', '#f97316'],
            ['Transporte', 'expense', '#38bdf8'],
            ['Vivienda', 'expense', '#a78bfa'],
            ['Servicios', 'expense', '#facc15'],
            ['Salud', 'expense', '#f43f5e'],
            ['Entretenimiento', 'expense', '#ec4899'],
            ['Educación', 'expense', '#14b8a6'],
            ['Otros gastos', 'expense', '#94a3b8'],
            // Ingresos
            ['Salario', 'income', '#34d399'],
            ['Freelance', 'income', '#22d3ee'],
            ['Inversiones', 'income', '#84cc16'],
            ['Otros ingresos', 'income', '#a3e635'],
        ];

        foreach ($categories as [$name, $type, $color]) {
            Category::updateOrCreate(
                ['name' => $name, 'type' => $type],
                ['color' => $color],
            );
        }
    }
}
