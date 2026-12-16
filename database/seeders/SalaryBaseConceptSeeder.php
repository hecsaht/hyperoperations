<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SalaryConcept;

class SalaryBaseConceptSeeder extends Seeder
{
    public function run()
    {
        // Crear el concepto base "Sueldo Bruto" si no existe
        SalaryConcept::firstOrCreate(
            ['type' => 'base'],
            [
                'name' => 'Sueldo Bruto',
                'type' => 'base',
                'calculation_type' => 'fixed',
                'value' => 0,
                'sign' => 'positive',
                'is_active' => true,
                'sort_order' => 0,
            ]
        );
    }
}
