@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">
                        {{ $staff->full_name }}
                        <span class="text-sm font-normal text-gray-500">({{ $staff->username ?? '' }})</span>
                    </h2>
                    <div>
                        <a href="{{ route('salary.employees') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                <!-- ===== GENERAR NUEVO SUELDO ===== -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Generar Sueldo</h3>
                    <form method="POST" action="{{ route('salary.employees.generate', ['staff' => $staff->id]) }}" class="flex flex-wrap items-end gap-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-blue-700">Año</label>
                            <select name="year" class="mt-1 block rounded-md border-blue-300 shadow-sm focus:border-blue-500">
                                @for($y = date('Y'); $y >= 2020; $y--)
                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-blue-700">Mes</label>
                            <select name="month" class="mt-1 block rounded-md border-blue-300 shadow-sm focus:border-blue-500">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Generar Sueldo
                        </button>
                    </form>
                </div>

                <!-- ===== HISTORIAL DE SUELDOS ===== -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Historial de Sueldos</h3>
                @if($history->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mes/Año</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Base</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bruto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Descuentos</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Neto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aportes Empl.</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($history as $record)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        {{ \Carbon\Carbon::createFromDate($record->year, $record->month, 1)->translatedFormat('F Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ number_format($record->base_salary, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">{{ number_format($record->gross_salary ?? $record->base_salary, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">{{ number_format($record->total_deductions ?? 0, 2) }}</td>
                                    <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ number_format($record->net_salary, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">{{ number_format($record->employer_contributions, 2) }}</td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="{{ route('salary.employees.edit-history', [$staff, $record]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                        <form action="{{ route('salary.employees.destroy-history', [$staff, $record]) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar este registro?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">No hay sueldos registrados para este empleado.</p>
                @endif

                <!-- ===== CONCEPTOS ACTUALES ===== -->
                <h3 class="text-lg font-semibold text-gray-700 mt-6 mb-3">Conceptos Actuales</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Conceptos que se suman al base -->
                    <div>
                        <h4 class="font-medium text-gray-700">Sumas al Base</h4>
                        <ul class="mt-2 space-y-1">
                            @foreach($baseConcepts as $concept)
                                @php
                                    $value = $baseValues->get($concept->id);
                                    $isActive = $value && $value->is_active;
                                    $amount = $value ? $value->amount : 0;
                                @endphp
                                <li class="text-sm flex justify-between border-b border-gray-100 py-1">
                                    <span>{{ $concept->name }}</span>
                                    <span class="font-medium {{ $isActive ? 'text-green-600' : 'text-gray-400' }}">
                                        @if($isActive)
                                            {{ $value->is_percentage ? number_format($amount, 2) . '%' : '$ ' . number_format($amount, 2) }}
                                        @else
                                            <span class="line-through">Inactivo</span>
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Conceptos de descuento -->
                    <div>
                        <h4 class="font-medium text-gray-700">Descuentos</h4>
                        <ul class="mt-2 space-y-1">
                            @foreach($deductionConcepts as $concept)
                                @php
                                    $value = $deductionValues->get($concept->id);
                                    $isActive = $value && $value->is_active;
                                    $amount = $value ? $value->amount : 0;
                                @endphp
                                <li class="text-sm flex justify-between border-b border-gray-100 py-1">
                                    <span>{{ $concept->name }}</span>
                                    <span class="font-medium {{ $isActive ? 'text-red-600' : 'text-gray-400' }}">
                                        @if($isActive)
                                            {{ $value->is_percentage ? number_format($amount, 2) . '%' : '$ ' . number_format($amount, 2) }}
                                        @else
                                            <span class="line-through">Inactivo</span>
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Aportes del empleador -->
                    <div>
                        <h4 class="font-medium text-gray-700">Aportes del Empleador</h4>
                        <ul class="mt-2 space-y-1">
                            @foreach($employerConcepts as $concept)
                                @php
                                    $value = $employerValues->get($concept->id);
                                @endphp
                                <li class="text-sm flex justify-between border-b border-gray-100 py-1">
                                    <span>{{ $concept->name }}</span>
                                    <span class="font-medium">
                                        @if($value)
                                            {{ $value->is_percentage ? number_format($value->amount, 2) . '%' : '$ ' . number_format($value->amount, 2) }}
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('salary.employees.create') }}?staff_id={{ $staff->id }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Editar Conceptos</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
