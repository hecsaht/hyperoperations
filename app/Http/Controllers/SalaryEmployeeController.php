<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\SalaryEmployee;
use App\Models\SalaryConcept;
use App\Models\SalaryBaseConcept;
use App\Models\SalaryDeductionConcept;
use App\Models\SalaryEmployeeConcept;
use App\Models\SalaryHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalaryEmployeeController extends Controller
{
    public function index()
    {
        $staff = Staff::with(['salaryHistory' => function ($query) {
            $query->orderBy('year', 'desc')->orderBy('month', 'desc');
        }])->get();

        return view('salary.employees', compact('staff'));
    }

    public function create()
    {
        $staff = Staff::all();
        
        // Conceptos que se suman al base
        $baseConcepts = SalaryConcept::where('type', 'base_addition')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Conceptos de descuento
        $deductionConcepts = SalaryConcept::where('type', 'deduction')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Aportes del empleador
        $employerConcepts = SalaryConcept::where('type', 'employer')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('salary.create_employee', compact(
            'staff', 
            'baseConcepts', 
            'deductionConcepts', 
            'employerConcepts'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'base_salary' => 'nullable|numeric|min:0',
            'base_concepts' => 'array',
            'base_concepts.*.id' => 'required',
            'base_concepts.*.amount' => 'nullable|numeric',
            'base_concepts.*.is_percentage' => 'boolean',
            'base_concepts.*.is_active' => 'boolean',
            'deduction_concepts' => 'array',
            'deduction_concepts.*.id' => 'required',
            'deduction_concepts.*.amount' => 'nullable|numeric',
            'deduction_concepts.*.is_percentage' => 'boolean',
            'deduction_concepts.*.is_active' => 'boolean',
            'employer_concepts' => 'array',
            'employer_concepts.*.id' => 'required',
            'employer_concepts.*.amount' => 'nullable|numeric',
            'employer_concepts.*.is_percentage' => 'boolean',
        ]);

        $staffId = $validated['staff_id'];

        // Guardar o actualizar sueldo base
        if (!empty($validated['base_salary'])) {
            SalaryEmployee::updateOrCreate(
                ['staff_id' => $staffId],
                [
                    'base_salary' => $validated['base_salary'],
                    'effective_date' => now(),
                ]
            );
        }

        // Guardar conceptos base_addition
        if (!empty($validated['base_concepts'])) {
            foreach ($validated['base_concepts'] as $concept) {
                // Si es un concepto nuevo (id comienza con 'new_')
                if (str_starts_with($concept['id'], 'new_')) {
                    // Crear un nuevo concepto en salary_concepts
                    $newConcept = SalaryConcept::create([
                        'name' => $concept['name'] ?? 'Concepto adicional',
                        'type' => 'base_addition',
                        'calculation_type' => isset($concept['is_percentage']) && $concept['is_percentage'] ? 'percentage' : 'fixed',
                        'value' => $concept['amount'] ?? 0,
                        'sign' => 'positive',
                        'is_active' => $concept['is_active'] ?? true,
                    ]);
                    $conceptId = $newConcept->id;
                } else {
                    $conceptId = $concept['id'];
                }

                SalaryBaseConcept::updateOrCreate(
                    [
                        'staff_id' => $staffId,
                        'salary_concept_id' => $conceptId,
                    ],
                    [
                        'amount' => $concept['amount'] ?? 0,
                        'is_percentage' => $concept['is_percentage'] ?? false,
                        'is_active' => $concept['is_active'] ?? true,
                    ]
                );
            }
        }

        // Guardar conceptos de descuento
        if (!empty($validated['deduction_concepts'])) {
            foreach ($validated['deduction_concepts'] as $concept) {
                if (str_starts_with($concept['id'], 'new_')) {
                    $newConcept = SalaryConcept::create([
                        'name' => $concept['name'] ?? 'Concepto adicional',
                        'type' => 'deduction',
                        'calculation_type' => isset($concept['is_percentage']) && $concept['is_percentage'] ? 'percentage' : 'fixed',
                        'value' => $concept['amount'] ?? 0,
                        'sign' => 'negative',
                        'is_active' => $concept['is_active'] ?? true,
                    ]);
                    $conceptId = $newConcept->id;
                } else {
                    $conceptId = $concept['id'];
                }

                SalaryDeductionConcept::updateOrCreate(
                    [
                        'staff_id' => $staffId,
                        'salary_concept_id' => $conceptId,
                    ],
                    [
                        'amount' => $concept['amount'] ?? 0,
                        'is_percentage' => $concept['is_percentage'] ?? false,
                        'is_active' => $concept['is_active'] ?? true,
                    ]
                );
            }
        }

        // Guardar conceptos del empleador
        if (!empty($validated['employer_concepts'])) {
            foreach ($validated['employer_concepts'] as $concept) {
                if (str_starts_with($concept['id'], 'new_')) {
                    $newConcept = SalaryConcept::create([
                        'name' => $concept['name'] ?? 'Concepto adicional',
                        'type' => 'employer',
                        'calculation_type' => isset($concept['is_percentage']) && $concept['is_percentage'] ? 'percentage' : 'fixed',
                        'value' => $concept['amount'] ?? 0,
                        'sign' => 'positive',
                        'is_active' => true,
                    ]);
                    $conceptId = $newConcept->id;
                } else {
                    $conceptId = $concept['id'];
                }

                SalaryEmployeeConcept::updateOrCreate(
                    [
                        'staff_id' => $staffId,
                        'salary_concept_id' => $conceptId,
                    ],
                    [
                        'amount' => $concept['amount'] ?? 0,
                        'is_percentage' => $concept['is_percentage'] ?? false,
                    ]
                );
            }
        }

        return redirect()->route('salary.employees')
            ->with('success', 'Conceptos configurados correctamente.');
    }

    public function show(Staff $staff)
    {
        // Conceptos que se suman al base (S.A.C., antigüedad, etc.)
        $baseConcepts = SalaryConcept::where('type', 'base_addition')
            ->where('is_active', true)
            ->get();

        // Conceptos de descuento (Jubilación, Obra Social, etc.)
        $deductionConcepts = SalaryConcept::where('type', 'deduction')
            ->where('is_active', true)
            ->get();

        // Aportes del empleador
        $employerConcepts = SalaryConcept::where('type', 'employer')
            ->where('is_active', true)
            ->get();

        // Valores personalizados del empleado
        $baseValues = $staff->salaryBaseConcepts()
            ->whereIn('salary_concept_id', $baseConcepts->pluck('id'))
            ->get()
            ->keyBy('salary_concept_id');

        $deductionValues = $staff->salaryDeductionConcepts()
            ->whereIn('salary_concept_id', $deductionConcepts->pluck('id'))
            ->get()
            ->keyBy('salary_concept_id');

        $employerValues = $staff->salaryEmployeeConcepts()
            ->whereIn('salary_concept_id', $employerConcepts->pluck('id'))
            ->get()
            ->keyBy('salary_concept_id');

        // Historial de sueldos
        $history = $staff->salaryHistory()
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Sueldo base del empleado
        $salaryEmployee = SalaryEmployee::where('staff_id', $staff->id)
            ->orderBy('effective_date', 'desc')
            ->first();
        
        $baseSalary = $salaryEmployee->base_salary ?? 0;

        return view('salary.show_employee', compact(
            'staff',
            'baseConcepts',
            'deductionConcepts',
            'employerConcepts',
            'baseValues',
            'deductionValues',
            'employerValues',
            'history',
            'baseSalary'
        ));
    }

    public function generateSalary(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = $validated['year'];
        $month = $validated['month'];

        // Verificar si ya existe
        $existing = SalaryHistory::where('staff_id', $staff->id)
            ->where('year', $year)
            ->where('month', $month)
            ->first();

        if ($existing) {
            return redirect()->route('salary.employees.show', $staff)
                ->with('error', 'Ya existe un sueldo generado para este mes.');
        }

        // Obtener el sueldo base del empleado
        $salaryEmployee = SalaryEmployee::where('staff_id', $staff->id)
            ->orderBy('effective_date', 'desc')
            ->first();

        if (!$salaryEmployee) {
            return redirect()->route('salary.employees.show', $staff)
                ->with('error', 'El empleado no tiene un sueldo base asignado.');
        }

        $baseSalary = $salaryEmployee->base_salary;
        $details = [];

        // ===== 1. CALCULAR CONCEPTOS QUE SE SUMAN AL BASE =====
        $baseAdditions = 0;
        $baseAdditionConcepts = SalaryConcept::where('type', 'base_addition')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($baseAdditionConcepts as $concept) {
            $employeeConcept = SalaryBaseConcept::where('staff_id', $staff->id)
                ->where('salary_concept_id', $concept->id)
                ->first();

            $amount = 0;
            if ($employeeConcept && $employeeConcept->is_active) {
                if ($employeeConcept->is_percentage) {
                    $amount = $baseSalary * ($employeeConcept->amount / 100);
                } else {
                    $amount = $employeeConcept->amount;
                }
            }

            $baseAdditions += $amount;
            $details['base_additions'][] = [
                'name' => $concept->name,
                'amount' => $amount,
                'is_percentage' => $employeeConcept ? $employeeConcept->is_percentage : false,
                'is_active' => $employeeConcept ? $employeeConcept->is_active : false,
            ];
        }

        $grossSalary = $baseSalary + $baseAdditions;

        // ===== 2. CALCULAR DEDUCCIONES (sobre el sueldo bruto) =====
        $totalDeductions = 0;
        $deductionConcepts = SalaryConcept::where('type', 'deduction')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($deductionConcepts as $concept) {
            $employeeConcept = SalaryDeductionConcept::where('staff_id', $staff->id)
                ->where('salary_concept_id', $concept->id)
                ->first();

            $amount = 0;
            if ($employeeConcept && $employeeConcept->is_active) {
                if ($employeeConcept->is_percentage) {
                    $amount = $grossSalary * ($employeeConcept->amount / 100);
                } else {
                    $amount = $employeeConcept->amount;
                }
            }

            $totalDeductions += $amount;
            $details['deductions'][] = [
                'name' => $concept->name,
                'amount' => $amount,
                'is_active' => $employeeConcept ? $employeeConcept->is_active : false,
                'is_percentage' => $employeeConcept ? $employeeConcept->is_percentage : false,
            ];
        }

        $netSalary = $grossSalary - $totalDeductions;

        // ===== 3. CALCULAR APORTES DEL EMPLEADOR (sobre el sueldo bruto) =====
        $employerTotal = 0;
        $employerConcepts = SalaryConcept::where('type', 'employer')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($employerConcepts as $concept) {
            $employeeConcept = SalaryEmployeeConcept::where('staff_id', $staff->id)
                ->where('salary_concept_id', $concept->id)
                ->first();

            $amount = 0;
            if ($employeeConcept) {
                if ($employeeConcept->is_percentage) {
                    $amount = $grossSalary * ($employeeConcept->amount / 100);
                } else {
                    $amount = $employeeConcept->amount;
                }
            }

            $employerTotal += $amount;
            $details['employer_concepts'][] = [
                'name' => $concept->name,
                'amount' => $amount,
            ];
        }

        // Crear el registro histórico
        $history = SalaryHistory::create([
            'staff_id' => $staff->id,
            'year' => $year,
            'month' => $month,
            'base_salary' => $baseSalary,
            'gross_salary' => $grossSalary,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'employer_contributions' => $employerTotal,
            'details' => $details,
        ]);

        return redirect()->route('salary.employees.show', $staff)
            ->with('success', "Sueldo de " . Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') . " generado correctamente.");
    }

    public function editSalary(Staff $staff, SalaryHistory $salaryHistory)
    {
        if ($salaryHistory->staff_id != $staff->id) {
            abort(404);
        }

        return view('salary.edit_history', compact('staff', 'salaryHistory'));
    }

    public function updateSalary(Request $request, Staff $staff, SalaryHistory $salaryHistory)
    {
        if ($salaryHistory->staff_id != $staff->id) {
            abort(404);
        }

        $validated = $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'gross_salary' => 'nullable|numeric|min:0',
            'total_deductions' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'employer_contributions' => 'required|numeric|min:0',
        ]);

        $salaryHistory->update($validated);

        return redirect()->route('salary.employees.show', $staff)
            ->with('success', 'Sueldo actualizado correctamente.');
    }

    public function destroySalary(Staff $staff, SalaryHistory $salaryHistory)
    {
        if ($salaryHistory->staff_id != $staff->id) {
            abort(404);
        }

        $salaryHistory->delete();

        return redirect()->route('salary.employees.show', $staff)
            ->with('success', 'Sueldo eliminado correctamente.');
    }
}
