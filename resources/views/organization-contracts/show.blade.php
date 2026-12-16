@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <!-- === ENCABEZADO === -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                    <h2 class="text-2xl font-bold">{{ $contract->name }}</h2>
                    <div class="flex space-x-2 mt-2 sm:mt-0">
                        <a href="{{ route('organization-contracts.edit', [$organization, $contract]) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Editar Contrato</a>
                        <a href="{{ route('organization-contracts.index', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                <!-- === DETALLES DEL CONTRATO === -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <span class="text-sm text-gray-500">Organización</span>
                        <div class="font-medium">{{ $organization->name }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Período</span>
                        <div class="font-medium">{{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date ? $contract->end_date->format('d/m/Y') : 'Indefinido' }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Estado</span>
                        <div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $contract->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $contract->status_label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- === RESUMEN GLOBAL === -->
                @php
                    $totalItemsGlobal = 0;
                    $totalAmountGlobal = 0;
                    $currencyGlobal = null;
                    foreach ($months as $data) {
                        foreach ($data['items'] as $item) {
                            $totalItemsGlobal += $item->quantity;
                            $totalAmountGlobal += $item->unit_price * $item->quantity;
                            if (!$currencyGlobal) {
                                $currencyGlobal = $item->currency;
                            }
                        }
                    }
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Total de items</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($totalItemsGlobal, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Monto total del contrato</span>
                        <div class="text-xl font-bold text-blue-800">
                            {{ number_format($totalAmountGlobal, 2) }} {{ $currencyGlobal ?? 'USD' }}
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Meses con items</span>
                        <div class="text-xl font-bold text-blue-800">{{ $months->count() }}</div>
                    </div>
                </div>

                <!-- === ITEMS POR MES === -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Items por mes</h3>

                @if($months->isEmpty())
                    <p class="text-gray-500 mb-4">No hay items cargados para ningún mes.</p>
                @else
                    @foreach($months as $data)
                        @php
                            $monthSubtotal = 0;
                            $monthItems = 0;
                            foreach ($data['items'] as $item) {
                                $monthItems += $item->quantity;
                                $monthSubtotal += $item->unit_price * $item->quantity;
                            }
                            $monthCurrency = $data['items']->first()->currency ?? 'USD';
                        @endphp

                        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
                            <div class="bg-gray-50 px-4 py-2 flex flex-wrap justify-between items-center">
                                <h4 class="font-semibold text-gray-700">{{ \Carbon\Carbon::parse($data['month'])->format('F Y') }}</h4>
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-600">Items: <span class="font-medium">{{ number_format($monthItems, 0) }}</span></span>
                                    <span class="text-gray-600">Subtotal: <span class="font-bold text-blue-700">{{ number_format($monthSubtotal, 2) }} {{ $monthCurrency }}</span></span>
                                    <a href="{{ route('organization-contracts.edit-month', [$organization, $contract, $data['month']->format('Y-m-d')]) }}" class="text-blue-600 hover:text-blue-900 font-medium">Editar mes</a>
                                </div>
                            </div>

                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio unitario</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Moneda</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($data['items'] as $item)
                                        <tr>
                                            <td class="px-4 py-2 text-sm font-medium">{{ $item->item_name }}</td>
                                            <td class="px-4 py-2 text-sm">{{ $item->description ?? '—' }}</td>
                                            <td class="px-4 py-2 text-sm">{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="px-4 py-2 text-sm">{{ $item->quantity }}</td>
                                            <td class="px-4 py-2 text-sm">{{ $item->currency }}</td>
                                            <td class="px-4 py-2 text-sm font-medium">{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-2 text-sm text-gray-500 text-center">No hay items para este mes.</td>
                                        </tr>
                                    @endforelse
                                    <!-- FILA DE SUBTOTAL DEL MES -->
                                    @if($data['items']->isNotEmpty())
                                        <tr class="bg-gray-50 font-bold">
                                            <td colspan="5" class="px-4 py-2 text-sm text-right">Subtotal mes</td>
                                            <td class="px-4 py-2 text-sm text-blue-700">{{ number_format($monthSubtotal, 2) }} {{ $monthCurrency }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                @endif

                <!-- === BOTONES PARA AGREGAR NUEVOS MESES === -->
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('organization-contracts.edit-month', [$organization, $contract, now()->format('Y-m-d')]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Agregar mes actual
                    </a>
                    @if($lastMonth)
                        <a href="{{ route('organization-contracts.edit-month', [$organization, $contract, \Carbon\Carbon::parse($lastMonth)->addMonth()->format('Y-m-d')]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Agregar siguiente mes
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
