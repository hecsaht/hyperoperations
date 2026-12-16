@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Editar Concepto Salarial</h2>

                <form method="POST" action="{{ route('salary.update', $salaryConcept) }}">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre del concepto</label>
                            <input type="text" name="name" value="{{ old('name', $salaryConcept->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo</label>
                            <input type="text" value="{{ $salaryConcept->type }}" class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm" disabled>
                            <span class="text-xs text-gray-500">El tipo no se puede modificar.</span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de cálculo</label>
                            <select name="calculation_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                                <option value="percentage" {{ old('calculation_type', $salaryConcept->calculation_type) == 'percentage' ? 'selected' : '' }}>Porcentaje del sueldo bruto</option>
                                <option value="fixed" {{ old('calculation_type', $salaryConcept->calculation_type) == 'fixed' ? 'selected' : '' }}>Monto fijo</option>
                            </select>
                            @error('calculation_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Valor</label>
                            <input type="number" step="0.01" name="value" value="{{ old('value', $salaryConcept->value) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            <span class="text-xs text-gray-500">Si es porcentaje, ingrese el valor sin % (ej: 21.00). Si es fijo, ingrese el monto en ARS.</span>
                            @error('value') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        @if($salaryConcept->type == 'deduction' || $salaryConcept->type == 'employee')
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Signo</label>
                            <select name="sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                                <option value="positive" {{ old('sign', $salaryConcept->sign) == 'positive' ? 'selected' : '' }}>+ Suma</option>
                                <option value="negative" {{ old('sign', $salaryConcept->sign) == 'negative' ? 'selected' : '' }}>- Resta</option>
                            </select>
                            @error('sign') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        @else
                        <input type="hidden" name="sign" value="positive">
                        @endif
                        <div class="col-span-1 md:col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $salaryConcept->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-700">Activo</span>
                            </label>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Valor por defecto (para copiar)</label>
                            <input type="number" step="0.01" name="default_value" value="{{ old('default_value', $salaryConcept->default_value) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                            <span class="text-xs text-gray-500">Valor que se copiará al hacer clic en "Copiar valores por defecto".</span>
                            @error('default_value') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Actualizar</button>
                        <a href="{{ route('salary.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
