@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Conceptos Salariales</h2>
                    @can('create salary concepts')
                        <a href="{{ route('salary.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Nuevo Concepto</a>
                    @endcan
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <div class="mb-6">
                    <a href="{{ route('salary.employees') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                        Ver Salarios por Empleado
                    </a>
                </div>

                <!-- Sueldo Base -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Sueldo Base</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cálculo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($concepts->where('type', 'base') as $concept)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $concept->name }}</td>
                                <td class="px-6 py-4 text-sm"><span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Base</span></td>
                                <td class="px-6 py-4 text-sm">—</td>
                                <td class="px-6 py-4 text-sm">—</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $concept->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $concept->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="text-gray-400">No editable</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Sumas al Base -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Sumas al Sueldo Base</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cálculo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($concepts->where('type', 'base_addition') as $concept)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $concept->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? 'Porcentaje' : 'Fijo' }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? number_format($concept->value, 2) . '%' : '$ ' . number_format($concept->value, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $concept->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $concept->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    @can('edit salary concepts')
                                        <a href="{{ route('salary.edit', $concept) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    @endcan
                                    @can('delete salary concepts')
                                        <form action="{{ route('salary.destroy', $concept) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Descuentos -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Descuentos</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cálculo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Signo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($concepts->where('type', 'deduction') as $concept)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $concept->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? 'Porcentaje' : 'Fijo' }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? number_format($concept->value, 2) . '%' : '$ ' . number_format($concept->value, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $concept->sign === 'positive' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $concept->sign === 'positive' ? '+' : '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $concept->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $concept->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    @can('edit salary concepts')
                                        <a href="{{ route('salary.edit', $concept) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    @endcan
                                    @can('delete salary concepts')
                                        <form action="{{ route('salary.destroy', $concept) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Aportes del Empleador -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Aportes del Empleador</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cálculo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($concepts->where('type', 'employer') as $concept)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $concept->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? 'Porcentaje' : 'Fijo' }}</td>
                                <td class="px-6 py-4 text-sm">{{ $concept->calculation_type === 'percentage' ? number_format($concept->value, 2) . '%' : '$ ' . number_format($concept->value, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $concept->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $concept->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    @can('edit salary concepts')
                                        <a href="{{ route('salary.edit', $concept) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    @endcan
                                    @can('delete salary concepts')
                                        <form action="{{ route('salary.destroy', $concept) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    @endcan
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
