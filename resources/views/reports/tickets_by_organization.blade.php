@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <h2 class="text-2xl font-bold mb-4">Tickets por Organización</h2>

                <!-- Filtro de fechas -->
                <form method="GET" action="{{ route('reports.tickets-by-organization') }}" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha inicio</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Filtrar</button>
                        </div>
                    </div>
                </form>

                <!-- ======= RESUMEN ======= -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Resumen del período</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="text-sm text-blue-600 font-medium">Total Organizaciones</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $summaryData['total_organizations'] }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="text-sm text-green-600 font-medium">Total Tickets</div>
                            <div class="text-2xl font-bold text-green-800">{{ $summaryData['total_tickets'] }}</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Porcentaje</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($summaryData['statuses'] as $status)
                                    <tr>
                                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $status['name'] }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-700">{{ $status['count'] }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-700">
                                            {{ number_format($status['percentage'], 2) }}%
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ======= TABLA DETALLADA ======= -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Detalle por organización</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organización</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                @foreach($statusNames as $name)
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ $name }}</th>
                                @endforeach
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aún Abiertos</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reportData as $row)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $row['organization'] }}</td>
                                <td class="px-6 py-4 text-sm">{{ $row['total'] }}</td>
                                @foreach($statusNames as $name)
                                    @php
                                        $key = 'status_' . $name;
                                    @endphp
                                    <td class="px-6 py-4 text-sm">{{ $row[$key] ?? 0 }}</td>
                                @endforeach
                                <td class="px-6 py-4 text-sm font-bold">{{ $row['still_open'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ 2 + count($statusNames) + 1 }}" class="px-6 py-4 text-center text-sm text-gray-500">No hay datos para el período seleccionado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
