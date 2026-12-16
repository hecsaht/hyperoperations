@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Salarios por Empleado</h2>
                    <div>
                        <a href="{{ route('salary.employees.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Nuevo Conceptos</a>
                        <a href="{{ route('salary.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Conceptos</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empleado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Último Sueldo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Última Actualización</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($staff as $member)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">
                                    {{ $member->full_name }}
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $member->username ?? '' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @php
                                        $lastSalary = $member->salaryHistory->first();
                                    @endphp
                                    @if($lastSalary)
                                        <span class="font-bold text-blue-600">{{ number_format($lastSalary->net_salary, 2) }}</span>
                                        <span class="text-xs text-gray-500">({{ $lastSalary->month }}/{{ $lastSalary->year }})</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $member->updated_at ? $member->updated_at->format('d/m/Y') : '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('salary.employees.show', $member) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                    <a href="{{ route('salary.employees.create') }}?staff_id={{ $member->id }}" class="text-yellow-600 hover:text-yellow-900">Configurar</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
