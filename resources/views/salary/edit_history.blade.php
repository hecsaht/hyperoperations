@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">
                        Editar Sueldo - {{ $staff->first_name ?? '' }} {{ $staff->last_name ?? '' }}
                        <span class="text-sm font-normal text-gray-500">
                            {{ \Carbon\Carbon::createFromDate($salaryHistory->year, $salaryHistory->month, 1)->translatedFormat('F Y') }}
                        </span>
                    </h2>
                    <a href="{{ route('salary.employees.show', $staff) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                </div>

                <form method="POST" action="{{ route('salary.employees.update-history', [$staff, $salaryHistory]) }}">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sueldo Base</label>
                            <input type="number" step="0.01" name="base_salary" value="{{ old('base_salary', $salaryHistory->base_salary) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('base_salary') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sueldo Neto</label>
                            <input type="number" step="0.01" name="net_salary" value="{{ old('net_salary', $salaryHistory->net_salary) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('net_salary') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Aportes del Empleador</label>
                            <input type="number" step="0.01" name="employer_contributions" value="{{ old('employer_contributions', $salaryHistory->employer_contributions) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('employer_contributions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Actualizar</button>
                        <a href="{{ route('salary.employees.show', $staff) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
