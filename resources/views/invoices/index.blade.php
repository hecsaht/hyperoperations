@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Facturas de {{ $organization->name }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @can('create invoices')
                            <a href="{{ route('invoices.create', $organization) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Nueva Factura</a>
                        @endcan
                        <a href="{{ route('invoices.print', $organization) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Imprimir PDF
                        </a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nº Factura</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha emisión</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Neto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IVA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total con IVA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deducciones</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Pagado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Saldo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($invoices as $invoice)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $invoice->invoice_number }}</td>
                                <td class="px-6 py-4 text-sm">{{ $invoice->issue_date->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm">{{ number_format($invoice->subtotal, 2) }}</td>
                                <td class="px-6 py-4 text-sm">{{ number_format($invoice->vat_amount, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-bold">{{ number_format($invoice->total_with_vat, 2) }}</td>
                                <td class="px-6 py-4 text-sm">{{ number_format($invoice->total_deductions, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-blue-800">{{ number_format($invoice->total_paid, 2) }}</td>
                                <td class="px-6 py-4 text-sm font-bold {{ $invoice->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($invoice->balance, 2) }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $invoice->status_badge_class }}">
                                        {{ $invoice->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center space-x-2 flex-wrap">
                                        <a href="{{ route('invoices.show', [$organization, $invoice]) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                        @if($invoice->balance > 0)
                                            <a href="{{ route('payments.create.for-invoice', [$organization, $invoice]) }}" class="text-purple-600 hover:text-purple-900">Cargar Pago</a>
                                        @endif
                                        <a href="{{ route('invoices.edit', [$organization, $invoice]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                        @can('delete invoices')
                                            <form action="{{ route('invoices.destroy', [$organization, $invoice]) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('¿Eliminar?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('organizations.show', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver a organización</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
