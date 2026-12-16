@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Configurar Conceptos por Empleado</h2>
                    <div>
                        <a href="{{ route('salary.employees') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('salary.employees.store') }}" id="salaryForm">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Empleado</label>
                        <select name="staff_id" id="staff_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            <option value="">Seleccionar empleado</option>
                            @foreach($staff as $member)
                                <option value="{{ $member->id }}" {{ request('staff_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('staff_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Sueldo Base (ARS)</label>
                        @php
                            $selectedStaffId = request('staff_id');
                            $baseSalary = 0;
                            if ($selectedStaffId) {
                                $salaryEmployee = \App\Models\SalaryEmployee::where('staff_id', $selectedStaffId)
                                    ->orderBy('effective_date', 'desc')
                                    ->first();
                                if ($salaryEmployee) {
                                    $baseSalary = $salaryEmployee->base_salary;
                                }
                            }
                        @endphp
                        <input type="number" step="0.01" name="base_salary" id="base_salary" value="{{ old('base_salary', $baseSalary) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        <span class="text-xs text-gray-500">Este valor se usará como base para todos los cálculos.</span>
                        @error('base_salary') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- ===== CONCEPTOS QUE SE SUMAN AL BASE ===== -->
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-700">Sumas al Sueldo Base</h3>
                        <button type="button" class="copy-base-btn bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                            Copiar valores por defecto
                        </button>
                    </div>
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">%</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activo</th>
                                </tr>
                            </thead>
                            <tbody id="baseConceptsContainer">
                                @foreach($baseConcepts as $concept)
                                    @php
                                        $existingValue = null;
                                        if (request('staff_id')) {
                                            $existing = \App\Models\SalaryBaseConcept::where('staff_id', request('staff_id'))
                                                ->where('salary_concept_id', $concept->id)
                                                ->first();
                                            if ($existing) {
                                                $existingValue = $existing;
                                            }
                                        }
                                    @endphp
                                    <tr class="base-row">
                                        <td class="px-6 py-3 text-sm">
                                            {{ $concept->name }}
                                            <input type="hidden" name="base_concepts[{{ $loop->index }}][id]" value="{{ $concept->id }}">
                                        </td>
                                        <td class="px-6 py-3">
                                            <input type="number" step="0.01" name="base_concepts[{{ $loop->index }}][amount]" 
                                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm base-value" 
                                                   data-concept-id="{{ $concept->id }}"
                                                   value="{{ old("base_concepts.{$loop->index}.amount", $existingValue ? $existingValue->amount : '') }}" 
                                                   placeholder="Valor">
                                        </td>
                                        <td class="px-6 py-3">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="base_concepts[{{ $loop->index }}][is_percentage]" value="1" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm base-percent"
                                                       data-concept-id="{{ $concept->id }}"
                                                       {{ old("base_concepts.{$loop->index}.is_percentage", $existingValue ? $existingValue->is_percentage : false) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-600">%</span>
                                            </label>
                                        </td>
                                        <td class="px-6 py-3">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="base_concepts[{{ $loop->index }}][is_active]" value="1" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm base-active"
                                                       {{ old("base_concepts.{$loop->index}.is_active", $existingValue ? $existingValue->is_active : true) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-600">Activo</span>
                                            </label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="add-base-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                        + Agregar concepto adicional
                    </button>

                    <hr class="my-6">

                    <!-- ===== CONCEPTOS DE DESCUENTO ===== -->
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-700">Descuentos</h3>
                        <button type="button" class="copy-deduction-btn bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                            Copiar valores por defecto
                        </button>
                    </div>
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">%</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activo</th>
                                </tr>
                            </thead>
                            <tbody id="deductionConceptsContainer">
                                @foreach($deductionConcepts as $concept)
                                    @php
                                        $existingValue = null;
                                        if (request('staff_id')) {
                                            $existing = \App\Models\SalaryDeductionConcept::where('staff_id', request('staff_id'))
                                                ->where('salary_concept_id', $concept->id)
                                                ->first();
                                            if ($existing) {
                                                $existingValue = $existing;
                                            }
                                        }
                                    @endphp
                                    <tr class="deduction-row">
                                        <td class="px-6 py-3 text-sm">
                                            {{ $concept->name }}
                                            <span class="text-xs text-gray-500">({{ $concept->sign === 'positive' ? '+' : '-' }})</span>
                                            <input type="hidden" name="deduction_concepts[{{ $loop->index }}][id]" value="{{ $concept->id }}">
                                        </td>
                                        <td class="px-6 py-3">
                                            <input type="number" step="0.01" name="deduction_concepts[{{ $loop->index }}][amount]" 
                                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm deduction-value" 
                                                   data-concept-id="{{ $concept->id }}"
                                                   value="{{ old("deduction_concepts.{$loop->index}.amount", $existingValue ? $existingValue->amount : '') }}" 
                                                   placeholder="Valor">
                                        </td>
                                        <td class="px-6 py-3">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="deduction_concepts[{{ $loop->index }}][is_percentage]" value="1" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm deduction-percent"
                                                       data-concept-id="{{ $concept->id }}"
                                                       {{ old("deduction_concepts.{$loop->index}.is_percentage", $existingValue ? $existingValue->is_percentage : false) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-600">%</span>
                                            </label>
                                        </td>
                                        <td class="px-6 py-3">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="deduction_concepts[{{ $loop->index }}][is_active]" value="1" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm deduction-active"
                                                       {{ old("deduction_concepts.{$loop->index}.is_active", $existingValue ? $existingValue->is_active : true) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-600">Activo</span>
                                            </label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="add-deduction-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                        + Agregar concepto adicional
                    </button>

                    <hr class="my-6">

                    <!-- ===== APORTES DEL EMPLEADOR ===== -->
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-700">Aportes del Empleador</h3>
                        <button type="button" class="copy-employer-btn bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                            Copiar valores por defecto
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">%</th>
                                </tr>
                            </thead>
                            <tbody id="employerConceptsContainer">
                                @foreach($employerConcepts as $concept)
                                    @php
                                        $existingValue = null;
                                        if (request('staff_id')) {
                                            $existing = \App\Models\SalaryEmployeeConcept::where('staff_id', request('staff_id'))
                                                ->where('salary_concept_id', $concept->id)
                                                ->first();
                                            if ($existing) {
                                                $existingValue = $existing;
                                            }
                                        }
                                    @endphp
                                    <tr class="employer-row">
                                        <td class="px-6 py-3 text-sm">
                                            {{ $concept->name }}
                                            <input type="hidden" name="employer_concepts[{{ $loop->index }}][id]" value="{{ $concept->id }}">
                                        </td>
                                        <td class="px-6 py-3">
                                            <input type="number" step="0.01" name="employer_concepts[{{ $loop->index }}][amount]" 
                                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm employer-value" 
                                                   data-concept-id="{{ $concept->id }}"
                                                   value="{{ old("employer_concepts.{$loop->index}.amount", $existingValue ? $existingValue->amount : '') }}" 
                                                   placeholder="Valor">
                                        </td>
                                        <td class="px-6 py-3">
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="employer_concepts[{{ $loop->index }}][is_percentage]" value="1" 
                                                       class="rounded border-gray-300 text-blue-600 shadow-sm employer-percent"
                                                       data-concept-id="{{ $concept->id }}"
                                                       {{ old("employer_concepts.{$loop->index}.is_percentage", $existingValue ? $existingValue->is_percentage : false) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-600">%</span>
                                            </label>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="add-employer-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                        + Agregar concepto adicional
                    </button>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>
                        <a href="{{ route('salary.employees') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // ============================================================
    // DATOS DE CONCEPTOS DESDE PHP
    // ============================================================
    var baseDefaultValues = {
        @foreach($baseConcepts as $concept)
            '{{ $concept->id }}': '{{ $concept->default_value ?? '' }}',
        @endforeach
    };

    // DEPURACIÓN: Mostrar en consola los valores
    console.log('Base Default Values:', baseDefaultValues);

    // ============================================================
    // 1. COPIAR VALORES POR DEFECTO - SUMAS AL BASE
    // ============================================================
    var copyBaseBtn = document.querySelector('.copy-base-btn');
    if (copyBaseBtn) {
        copyBaseBtn.addEventListener('click', function() {
            console.log('Copiando valores por defecto - Base');
            document.querySelectorAll('#baseConceptsContainer .base-row').forEach(function(row) {
                var valueInput = row.querySelector('.base-value');
                var percentCheck = row.querySelector('.base-percent');
                var activeCheck = row.querySelector('.base-active');
                
                if (valueInput) {
                    var conceptId = valueInput.dataset.conceptId;
                    console.log('Concepto ID:', conceptId, 'Valor:', baseDefaultValues[conceptId]);
                    if (baseDefaultValues[conceptId] !== undefined && baseDefaultValues[conceptId] !== '') {
                        valueInput.value = baseDefaultValues[conceptId];
                    } else {
                        // Si no hay valor por defecto, usar un valor de ejemplo
                        valueInput.value = '10.00';
                    }
                }
                if (percentCheck) percentCheck.checked = false;
                if (activeCheck) activeCheck.checked = true;
            });
        });
    } else {
        console.error('Botón .copy-base-btn no encontrado');
    }

    // ============================================================
    // 2. COPIAR VALORES POR DEFECTO - DESCUENTOS
    // ============================================================
    var deductionDefaultValues = {
        @foreach($deductionConcepts as $concept)
            '{{ $concept->id }}': '{{ $concept->default_value ?? '' }}',
        @endforeach
    };

    console.log('Deduction Default Values:', deductionDefaultValues);

    var copyDeductionBtn = document.querySelector('.copy-deduction-btn');
    if (copyDeductionBtn) {
        copyDeductionBtn.addEventListener('click', function() {
            console.log('Copiando valores por defecto - Deducciones');
            document.querySelectorAll('#deductionConceptsContainer .deduction-row').forEach(function(row) {
                var valueInput = row.querySelector('.deduction-value');
                var percentCheck = row.querySelector('.deduction-percent');
                var activeCheck = row.querySelector('.deduction-active');
                
                if (valueInput) {
                    var conceptId = valueInput.dataset.conceptId;
                    if (deductionDefaultValues[conceptId] !== undefined && deductionDefaultValues[conceptId] !== '') {
                        valueInput.value = deductionDefaultValues[conceptId];
                    } else {
                        valueInput.value = '5.00';
                    }
                }
                if (percentCheck) percentCheck.checked = false;
                if (activeCheck) activeCheck.checked = true;
            });
        });
    }

    // ============================================================
    // 3. COPIAR VALORES POR DEFECTO - APORTES DEL EMPLEADOR
    // ============================================================
    var employerDefaultValues = {
        @foreach($employerConcepts as $concept)
            '{{ $concept->id }}': '{{ $concept->default_value ?? '' }}',
        @endforeach
    };

    console.log('Employer Default Values:', employerDefaultValues);

    var copyEmployerBtn = document.querySelector('.copy-employer-btn');
    if (copyEmployerBtn) {
        copyEmployerBtn.addEventListener('click', function() {
            console.log('Copiando valores por defecto - Empleador');
            document.querySelectorAll('#employerConceptsContainer .employer-row').forEach(function(row) {
                var valueInput = row.querySelector('.employer-value');
                var percentCheck = row.querySelector('.employer-percent');
                
                if (valueInput) {
                    var conceptId = valueInput.dataset.conceptId;
                    if (employerDefaultValues[conceptId] !== undefined && employerDefaultValues[conceptId] !== '') {
                        valueInput.value = employerDefaultValues[conceptId];
                    } else {
                        valueInput.value = '3.00';
                    }
                }
                if (percentCheck) percentCheck.checked = false;
            });
        });
    }

    // ============================================================
    // 4. AGREGAR CONCEPTO ADICIONAL - SUMAS AL BASE
    // ============================================================
    var baseCounter = {{ $baseConcepts->count() }};
    document.querySelector('.add-base-btn').addEventListener('click', function() {
        var container = document.getElementById('baseConceptsContainer');
        var row = document.createElement('tr');
        row.className = 'base-row';
        row.innerHTML = `
            <td class="px-6 py-3">
                <input type="text" name="base_concepts[${baseCounter}][name]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Nombre del concepto">
                <input type="hidden" name="base_concepts[${baseCounter}][id]" value="new_${baseCounter}">
            </td>
            <td class="px-6 py-3">
                <input type="number" step="0.01" name="base_concepts[${baseCounter}][amount]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Valor">
            </td>
            <td class="px-6 py-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="base_concepts[${baseCounter}][is_percentage]" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span class="ml-2 text-sm text-gray-600">%</span>
                </label>
            </td>
            <td class="px-6 py-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="base_concepts[${baseCounter}][is_active]" value="1" checked
                           class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span class="ml-2 text-sm text-gray-600">Activo</span>
                </label>
                <button type="button" class="remove-row ml-2 text-red-600 hover:text-red-900 text-sm font-bold">✕</button>
            </td>
        `;
        container.appendChild(row);
        baseCounter++;

        row.querySelector('.remove-row').addEventListener('click', function() {
            row.remove();
        });
    });

    // ============================================================
    // 5. AGREGAR CONCEPTO ADICIONAL - DESCUENTOS
    // ============================================================
    var deductionCounter = {{ $deductionConcepts->count() }};
    document.querySelector('.add-deduction-btn').addEventListener('click', function() {
        var container = document.getElementById('deductionConceptsContainer');
        var row = document.createElement('tr');
        row.className = 'deduction-row';
        row.innerHTML = `
            <td class="px-6 py-3">
                <input type="text" name="deduction_concepts[${deductionCounter}][name]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Nombre del concepto">
                <input type="hidden" name="deduction_concepts[${deductionCounter}][id]" value="new_${deductionCounter}">
            </td>
            <td class="px-6 py-3">
                <input type="number" step="0.01" name="deduction_concepts[${deductionCounter}][amount]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Valor">
            </td>
            <td class="px-6 py-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="deduction_concepts[${deductionCounter}][is_percentage]" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span class="ml-2 text-sm text-gray-600">%</span>
                </label>
            </td>
            <td class="px-6 py-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="deduction_concepts[${deductionCounter}][is_active]" value="1" checked
                           class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span class="ml-2 text-sm text-gray-600">Activo</span>
                </label>
                <button type="button" class="remove-row ml-2 text-red-600 hover:text-red-900 text-sm font-bold">✕</button>
            </td>
        `;
        container.appendChild(row);
        deductionCounter++;

        row.querySelector('.remove-row').addEventListener('click', function() {
            row.remove();
        });
    });

    // ============================================================
    // 6. AGREGAR CONCEPTO ADICIONAL - APORTES DEL EMPLEADOR
    // ============================================================
    var employerCounter = {{ $employerConcepts->count() }};
    document.querySelector('.add-employer-btn').addEventListener('click', function() {
        var container = document.getElementById('employerConceptsContainer');
        var row = document.createElement('tr');
        row.className = 'employer-row';
        row.innerHTML = `
            <td class="px-6 py-3">
                <input type="text" name="employer_concepts[${employerCounter}][name]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Nombre del concepto">
                <input type="hidden" name="employer_concepts[${employerCounter}][id]" value="new_${employerCounter}">
            </td>
            <td class="px-6 py-3">
                <input type="number" step="0.01" name="employer_concepts[${employerCounter}][amount]" 
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" 
                       placeholder="Valor">
            </td>
            <td class="px-6 py-3">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="employer_concepts[${employerCounter}][is_percentage]" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span class="ml-2 text-sm text-gray-600">%</span>
                </label>
                <button type="button" class="remove-row ml-2 text-red-600 hover:text-red-900 text-sm font-bold">✕</button>
            </td>
        `;
        container.appendChild(row);
        employerCounter++;

        row.querySelector('.remove-row').addEventListener('click', function() {
            row.remove();
        });
    });

});
</script>
@endsection
