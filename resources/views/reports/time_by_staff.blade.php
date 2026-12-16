@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <h2 class="text-2xl font-bold mb-4">Tiempos por Miembro</h2>

                <!-- Filtro de fechas -->
                <form method="GET" action="{{ route('reports.time-by-staff') }}" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha inicio</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Filtrar</button>
                            <a href="{{ route('reports.time-by-staff') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- ======= TARJETAS DE RESUMEN ======= -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Resumen del período</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="text-sm text-blue-600 font-medium">Total de tiempo registrado</div>
                            <div class="text-2xl font-bold text-blue-800">{{ number_format($totals['total_hours'], 2) }} horas</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="text-sm text-green-600 font-medium">Miembros con tiempo</div>
                            <div class="text-2xl font-bold text-green-800">{{ count($reportData) }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                            <div class="text-sm text-purple-600 font-medium">Organizaciones atendidas</div>
                            <div class="text-2xl font-bold text-purple-800">{{ count($totals['members'] ?? []) }}</div>
                        </div>
                    </div>

                    <!-- Resumen por organización -->
                    @if(!empty($totals['members']) && count($totals['members']) > 0)
                        <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <h4 class="font-semibold text-gray-700 mb-2">Tiempo por organización</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                                @foreach($totals['members'] as $org)
                                    <div class="bg-white p-2 rounded border border-gray-200 flex justify-between">
                                        <span class="text-sm font-medium">{{ $org['org_name'] }}</span>
                                        <span class="text-sm font-bold text-blue-600">{{ number_format($org['hours'], 2) }} h</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-2 text-sm text-gray-500">
                        Mostrando estadísticas del {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                    </div>
                </div>

                <!-- ======= TABLA DETALLADA ======= -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Detalle por miembro</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Miembro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Horas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organizaciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reportData as $index => $row)
                            <tr>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('reports.staff-tickets', ['staffId' => $row['staff_id'], 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                                       class="text-blue-600 hover:text-blue-900 hover:underline font-medium">
                                        {{ $index + 1 }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium">{{ $row['fullname'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['username'] }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ number_format($row['total_hours'], 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if(!empty($row['organizations']))
                                        @foreach($row['organizations'] as $org)
                                            <span class="inline-flex items-center mr-2 mb-1 px-2 py-1 bg-gray-100 rounded text-xs">
                                                {{ $org['org_name'] }}
                                                <span class="ml-1 font-bold text-blue-600">{{ number_format($org['hours'], 2) }}h</span>
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No hay datos para el período seleccionado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm text-gray-700 uppercase">TOTALES:</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ number_format($totals['total_hours'], 2) }} h</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
