@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <h2 class="text-2xl font-bold mb-4">Tickets por Miembro</h2>

                <!-- Filtro de fechas -->
                <form method="GET" action="{{ route('reports.tickets-by-staff') }}" class="mb-6">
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
                            <a href="{{ route('reports.tickets-by-staff') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- ======= TARJETAS DE RESUMEN ======= -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Resumen del período</h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="text-sm text-blue-600 font-medium">Total Open Tickets</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $totals['open'] }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="text-sm text-green-600 font-medium">Total Resolved Tickets</div>
                            <div class="text-2xl font-bold text-green-800">{{ $totals['closed'] }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                            <div class="text-sm text-purple-600 font-medium">Total Tickets</div>
                            <div class="text-2xl font-bold text-purple-800">{{ $totals['total'] }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <div class="text-sm text-yellow-600 font-medium">Overall Resolution Rate</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ number_format($overallRate, 1) }}%</div>
                        </div>
                    </div>

                    <div class="mt-2 text-sm text-gray-500">
                        Showing statistics from {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                    </div>
                </div>

                <!-- ======= TABLA DETALLADA ======= -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Detalle por miembro</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Open Tickets</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resolved Tickets</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Tickets</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resolution Rate</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reportData as $index => $row)
                            <tr>
                                <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium">{{ $row['fullname'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['username'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['open'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['closed'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['total'] }}</td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $row['total'] > 0 ? number_format(($row['closed'] / $row['total']) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No hay datos para el período seleccionado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <!-- Fila de totales -->
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right text-sm text-gray-700 uppercase">TOTALS:</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ $totals['open'] }}</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ $totals['closed'] }}</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ $totals['total'] }}</td>
                                <td class="px-6 py-3 text-sm text-gray-900">{{ number_format($overallRate, 1) }}%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
