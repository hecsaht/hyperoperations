<?php

namespace App\Http\Controllers;

use App\Models\SalaryConcept;
use Illuminate\Http\Request;

class SalaryConceptController extends Controller
{
    public function index()
    {
        $concepts = SalaryConcept::orderBy('type')
            ->orderBy('sort_order')
            ->get();

        return view('salary.index', compact('concepts'));
    }

    public function create()
    {
        return view('salary.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:base,base_addition,deduction,employer',
            'calculation_type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'default_value' => 'nullable|numeric|min:0',  // <--- NUEVO
            'sign' => 'nullable|in:positive,negative',
            'is_active' => 'boolean',
        ]);

        // Asegurar que solo hay un concepto base
        if ($validated['type'] === 'base') {
            $existingBase = SalaryConcept::where('type', 'base')->first();
            if ($existingBase) {
                return back()->withErrors(['type' => 'Ya existe un concepto base. No se puede crear otro.']);
            }
            $validated['sign'] = 'positive';
        }

        // Para base_addition siempre es positivo (suma)
        if ($validated['type'] === 'base_addition') {
            $validated['sign'] = 'positive';
        }

        // Para deduction, el signo es obligatorio (generalmente negativo)
        if ($validated['type'] === 'deduction' && empty($validated['sign'])) {
            $validated['sign'] = 'negative';
        }

        // Para employer, signo no aplica
        if ($validated['type'] === 'employer') {
            $validated['sign'] = 'positive';
        }

        // Si es employee (legacy), mantener compatibilidad
        if ($validated['type'] === 'employee') {
            $validated['sign'] = $validated['sign'] ?? 'positive';
        }

        SalaryConcept::create($validated);

        return redirect()->route('salary.index')
            ->with('success', 'Concepto creado exitosamente.');
    }

    public function edit(SalaryConcept $salaryConcept)
    {
        return view('salary.edit', compact('salaryConcept'));
    }

    public function update(Request $request, SalaryConcept $salaryConcept)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'calculation_type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'default_value' => 'nullable|numeric|min:0',  // <--- NUEVO
            'sign' => 'nullable|in:positive,negative',
            'is_active' => 'boolean',
        ]);

        // No permitir cambiar el tipo de un concepto base
        if ($salaryConcept->type === 'base') {
            $validated['sign'] = 'positive';
        }

        if ($salaryConcept->type === 'base_addition') {
            $validated['sign'] = 'positive';
        }

        if ($salaryConcept->type === 'employer') {
            $validated['sign'] = 'positive';
        }

        if ($salaryConcept->type === 'deduction' && empty($validated['sign'])) {
            $validated['sign'] = 'negative';
        }

        $salaryConcept->update($validated);

        return redirect()->route('salary.index')
            ->with('success', 'Concepto actualizado.');
    }

    public function destroy(SalaryConcept $salaryConcept)
    {
        // No permitir eliminar el concepto base
        if ($salaryConcept->type === 'base') {
            return redirect()->route('salary.index')
                ->with('error', 'No se puede eliminar el concepto base.');
        }

        // Verificar si está en uso
        if ($salaryConcept->salaryDetails()->count() > 0) {
            return redirect()->route('salary.index')
                ->with('error', 'No se puede eliminar porque está siendo utilizado en salarios.');
        }

        $salaryConcept->delete();

        return redirect()->route('salary.index')
            ->with('success', 'Concepto eliminado.');
    }
}
