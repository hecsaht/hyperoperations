@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">
                        Tickets de {{ $staff->firstname }} {{ $staff->lastname }}
                        <span class="text-sm font-normal text-gray-500">({{ $staff->username }})</span>
                    </h2>
                    <a href="{{ route('reports.time-by-staff', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Volver
                    </a>
                </div>

                <div class="text-sm text-gray-500 mb-4">
                    Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                </div>

                @if(count($tickets) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ticket #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organización</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cerrado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Horas</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($tickets as $ticket)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        <a href="https://{{ request()->getHost() }}/scp/tickets.php?id={{ $ticket->id }}" 
                                           target="_blank" 
                                           class="text-blue-600 hover:text-blue-900 hover:underline">
                                            #{{ $ticket->number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ $ticket->organization_name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($ticket->created)->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $ticket->closed ? \Carbon\Carbon::parse($ticket->closed)->format('d/m/Y H:i') : '—' }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @php
                                            $statusColors = [
                                                'open' => 'bg-yellow-100 text-yellow-800',
                                                'closed' => 'bg-green-100 text-green-800',
                                                'archived' => 'bg-gray-100 text-gray-800',
                                                'deleted' => 'bg-red-100 text-red-800',
                                            ];
                                            $color = $statusColors[$ticket->status_state] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="px-2 py-1 text-xs rounded-full {{ $color }}">
                                            {{ $ticket->status_name ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ number_format($ticket->total_hours, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="5" class="px-6 py-3 text-right text-sm text-gray-700 uppercase">TOTAL:</td>
                                    <td class="px-6 py-3 text-sm text-gray-900">
                                        @php
                                            $totalHours = 0;
                                            foreach($tickets as $ticket) {
                                                $totalHours += $ticket->total_hours;
                                            }
                                        @endphp
                                        {{ number_format($totalHours, 2) }} h
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                        <p class="text-sm text-yellow-700">No se encontraron tickets para este miembro en el período seleccionado.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
