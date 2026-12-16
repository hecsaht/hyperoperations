<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryEmployee extends Model
{
    protected $fillable = [
        'staff_id', 'base_salary', 'effective_date', 'notes'
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(SalaryDetail::class);
    }

    // Calcular el salario neto para este empleado
    public function calculateNetSalary()
    {
        $base = $this->base_salary;
        $net = $base;

        // Obtener conceptos de empleado (suman/restan)
        $concepts = SalaryConcept::where('type', 'employee')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $totalEmployeeConcepts = 0;

        foreach ($concepts as $concept) {
            $amount = 0;
            if ($concept->calculation_type === 'percentage') {
                $amount = $base * ($concept->value / 100);
            } else {
                $amount = $concept->value;
            }

            if ($concept->sign === 'negative') {
                $totalEmployeeConcepts -= $amount;
            } else {
                $totalEmployeeConcepts += $amount;
            }
        }

        $net = $base + $totalEmployeeConcepts;

        return [
            'base_salary' => $base,
            'employee_concepts_total' => $totalEmployeeConcepts,
            'net_salary' => $net,
        ];
    }

    // Calcular aportes del empleador
    public function calculateEmployerContributions()
    {
        $base = $this->base_salary;
        $net = $this->calculateNetSalary()['net_salary'];

        $employerConcepts = SalaryConcept::where('type', 'employer')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $totalEmployer = 0;
        $details = [];

        foreach ($employerConcepts as $concept) {
            $amount = 0;
            if ($concept->calculation_type === 'percentage') {
                // Porcentaje sobre el sueldo bruto (base)
                $amount = $base * ($concept->value / 100);
            } else {
                $amount = $concept->value;
            }

            $totalEmployer += $amount;
            $details[] = [
                'concept' => $concept,
                'amount' => $amount,
            ];
        }

        return [
            'total' => $totalEmployer,
            'details' => $details,
        ];
    }
}
