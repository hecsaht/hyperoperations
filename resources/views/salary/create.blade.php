@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Nuevo Concepto Salarial</h2>

                <form method="POST" action="{{ route('salary.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre del concepto</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo</label>
                            <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                                <option value="base" {{ old('type') == 'base' ? 'selected' : '' }}>Sueldo Base (único)</option>
                                <option value="base_addition" {{ old('type') == 'base_addition' ? 'selected' : '' }}>Suma al Sueldo Base</option>
                                <option value="deduction" {{ old('type') == 'deduction' ? 'selected' : '' }}>Descuento</option>
                                <option value="employer" {{ old('type') == 'employer' ? 'selected' : '' }}>Aporte del Empleador</option>
                            </select>
                            @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de cálculo</label>
                            <select name="calculation_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                                <option value="percentage" {{ old('calculation_type') == 'percentage' ? 'selected' : '' }}>Porcentaje del sueldo bruto</option>
                                <option value="fixed" {{ old('calculation_type') == 'fixed' ? 'selected' : '' }}>Monto fijo</option>
                            </select>
                            @error('calculation_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Valor</label>
                            <input type="number" step="0.01" name="value" value="{{ old('value') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            <span class="text-xs text-gray-500">Si es porcentaje, ingrese el valor sin % (ej: 21.00). Si es fijo, ingrese el monto en ARS.</span>
                            @error('value') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <!-- Signo - solo para descuentos -->
                        <div id="signField">
                            <label class="block text-sm font-medium text-gray-700">Signo</label>
                            <select name="sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                                <option value="positive" {{ old('sign') == 'positive' ? 'selected' : '' }}>+ Suma</option>
                                <option value="negative" {{ old('sign') == 'negative' ? 'selected' : '' }}>- Resta</option>
                            </select>
                            <span class="text-xs text-gray-500">Solo aplica para conceptos de tipo "Descuento".</span>
                            @error('sign') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-700">Activo</span>
                            </label>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Valor por defecto (para copiar)</label>
                            <input type="number" step="0.01" name="default_value" value="{{ old('default_value') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                            <span class="text-xs text-gray-500">Valor que se copiará al hacer clic en "Copiar valores por defecto" en la configuración por empleado.</span>
                            @error('default_value') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>
                        <a href="{{ route('salary.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('select[name="type"]');
    const signField = document.getElementById('signField');

    function toggleSignField() {
        if (typeSelect.value === 'deduction') {
            signField.style.display = 'block';
        } else {
            signField.style.display = 'none';
            // Resetear signo a positive cuando no es deduction
            document.querySelector('select[name="sign"]').value = 'positive';
        }
    }

    typeSelect.addEventListener('change', toggleSignField);
    toggleSignField(); // Ejecutar al cargar
});
</script>
@endsection
