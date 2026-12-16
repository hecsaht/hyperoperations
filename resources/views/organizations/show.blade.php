@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <!-- === TÍTULO === -->
                <h1 class="text-2xl font-bold mb-6">Detalle de Organización</h1>

                <!-- === DATOS DE LA ORGANIZACIÓN === -->
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="font-medium text-gray-500">ID</dt>
                        <dd class="mt-1">{{ $organization->id }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Nombre</dt>
                        <dd class="mt-1">{{ $organization->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Manager</dt>
                        <dd class="mt-1">
                            @if($organization->managerStaff)
                                {{ $organization->managerStaff->first_name }} {{ $organization->managerStaff->last_name }}
                                <span class="text-xs text-gray-500">({{ $organization->manager }})</span>
                            @else
                                {{ $organization->manager ?: '—' }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Estado</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 text-xs rounded-full {{ $organization->status == 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $organization->status_text }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Dominio</dt>
                        <dd class="mt-1">{{ $organization->domain }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Nombre CDATA</dt>
                        <dd class="mt-1">{{ $organization->cdata->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Dirección</dt>
                        <dd class="mt-1">{{ $organization->cdata->address ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Teléfono</dt>
                        <dd class="mt-1">{{ $organization->cdata->phone ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Sitio web</dt>
                        <dd class="mt-1">{{ $organization->cdata->website ?? '—' }}</dd>
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <dt class="font-medium text-gray-500">Notas</dt>
                        <dd class="mt-1">{{ $organization->cdata->notes ?? '—' }}</dd>
                    </div>
                </dl>

                <!-- === BOTÓN VOLVER === -->
                <div class="mt-6">
                    <a href="{{ route('organizations.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Volver</a>
                </div>

                <!-- ========================================= -->
                <!-- === RESUMEN FINANCIERO === -->
                <!-- ========================================= -->
                <hr class="my-8">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <div class="text-sm text-blue-600 font-medium">Total Facturado</div>
                        <div class="text-xl font-bold text-blue-800">$ {{ number_format($totalFacturado, 2) }}</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                        <div class="text-sm text-red-600 font-medium">Notas de Crédito</div>
                        <div class="text-xl font-bold text-red-800">$ {{ number_format($totalNotasCredito, 2) }}</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <div class="text-sm text-green-600 font-medium">Total Cobrado</div>
                        <div class="text-xl font-bold text-green-800">$ {{ number_format($totalCobrado, 2) }}</div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                        <div class="text-sm text-yellow-600 font-medium">Saldo Pendiente</div>
                        <div class="text-xl font-bold text-yellow-800">$ {{ number_format($saldoTotal, 2) }}</div>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- === SECCIÓN DE FACTURAS Y NOTAS DE CRÉDITO === -->
                <!-- ========================================= -->
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Facturas y Notas de Crédito</h3>

                <div class="mb-4 flex flex-wrap gap-2">
                    <a href="{{ route('invoices.index', $organization) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Ver facturas
                    </a>
                    <a href="{{ route('invoices.create', $organization) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Nueva Factura
                    </a>
                    <a href="{{ route('credit-notes.create', $organization) }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Nueva Nota de Crédito
                    </a>
                    <a href="{{ route('payments.create', $organization) }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Cargar Pago
                    </a>
                </div>

                @if($paginated->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @php
                                        // Función auxiliar para construir URLs de ordenamiento
                                        $buildSortUrl = function ($column) use ($organization, $sort, $direction) {
                                            $newDirection = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
                                            return route('organizations.show', [
                                                'organization' => $organization->id,
                                                'sort' => $column,
                                                'direction' => $newDirection,
                                            ]);
                                        };
                                        $sortIcon = function ($column) use ($sort, $direction) {
                                            if ($sort !== $column) return '↕';
                                            return $direction === 'asc' ? '↑' : '↓';
                                        };
                                    @endphp

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                                        <a href="{{ $buildSortUrl('type') }}" class="flex items-center space-x-1">
                                            <span>Tipo</span>
                                            <span class="text-gray-400">{{ $sortIcon('type') }}</span>
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                                        <a href="{{ $buildSortUrl('number') }}" class="flex items-center space-x-1">
                                            <span>Número</span>
                                            <span class="text-gray-400">{{ $sortIcon('number') }}</span>
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                                        <a href="{{ $buildSortUrl('date') }}" class="flex items-center space-x-1">
                                            <span>Fecha</span>
                                            <span class="text-gray-400">{{ $sortIcon('date') }}</span>
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                                        <a href="{{ $buildSortUrl('total') }}" class="flex items-center space-x-1">
                                            <span>Total</span>
                                            <span class="text-gray-400">{{ $sortIcon('total') }}</span>
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100">
                                        <a href="{{ $buildSortUrl('status') }}" class="flex items-center space-x-1">
                                            <span>Estado</span>
                                            <span class="text-gray-400">{{ $sortIcon('status') }}</span>
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($paginated as $item)
                                <tr class="{{ $item['type'] === 'credit_note' ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $item['type_badge'] }}">
                                            {{ $item['type_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium">{{ $item['number'] }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $item['date']->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm font-bold {{ $item['total'] < 0 ? 'text-red-600' : 'text-gray-900' }}">
                                        $ {{ number_format($item['total'], 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $item['status_badge_class'] }}">
                                            {{ $item['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ $item['url'] }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                            <a href="{{ $item['edit_url'] }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                            @if($item['payments_url'])
                                                <a href="{{ $item['payments_url'] }}" class="text-purple-600 hover:text-purple-900">Cargar Pago</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $paginated->links() }}
                    </div>
                @else
                    <p class="text-gray-500">Esta organización no tiene facturas ni notas de crédito.</p>
                @endif
                <!-- FIN SECCIÓN FACTURAS Y NOTAS DE CRÉDITO -->
                <!-- ========================================= -->

            </div> <!-- /p-6 -->
        </div> <!-- /bg-white -->
    </div> <!-- /max-w-7xl -->
</div> <!-- /py-12 -->
@endsection
