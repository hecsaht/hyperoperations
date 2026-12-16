@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <!-- === ENCABEZADO === -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                    <h2 class="text-2xl font-bold">Factura {{ $invoice->invoice_number }}</h2>
                    <div class="flex flex-wrap gap-2 mt-2 sm:mt-0">
                        <a href="{{ route('invoices.edit-items', [$organization, $invoice]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Editar items</a>
                        <a href="{{ route('invoices.edit', [$organization, $invoice]) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Editar datos</a>
                        <a href="{{ route('invoices.index', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                        @if($invoice->balance > 0)
                            <a href="{{ route('credit-notes.create.for-invoice', [$organization, $invoice]) }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">+ Nota de Crédito</a>
                        @endif
                    </div>
                </div>

                <!-- === DATOS DE LA FACTURA === -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 p-4 bg-gray-50 rounded-lg mb-6">
                    <div>
                        <span class="text-sm text-gray-500">Organización</span>
                        <div class="font-medium">{{ $organization->name }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fecha emisión</span>
                        <div class="font-medium">{{ $invoice->issue_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fecha vencimiento</span>
                        <div class="font-medium">{{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : '—' }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Estado</span>
                        <div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $invoice->status_badge_class }}">
                                {{ $invoice->status_label }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Saldo pendiente</span>
                        <div class="font-bold {{ $invoice->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($invoice->balance, 2) }}
                        </div>
                    </div>
                </div>

                <!-- === TOTALES === -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 p-4 bg-blue-50 rounded-lg border border-blue-200 mb-6">
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Subtotal Neto</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($invoice->subtotal, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">IVA ({{ number_format($invoice->vat_rate, 2) }}%)</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($invoice->vat_amount, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Total con IVA</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($invoice->total_with_vat, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Deducciones</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($invoice->total_deductions, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Total Pagado</span>
                        <div class="text-xl font-bold text-blue-800">{{ number_format($invoice->total_paid, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Notas de Crédito</span>
                        <div class="text-xl font-bold text-red-600">$ {{ number_format($invoice->total_credit_notes, 2) }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-blue-600 font-medium">Saldo Pendiente</span>
                        <div class="text-2xl font-bold {{ $invoice->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            $ {{ number_format($invoice->balance, 2) }}
                        </div>
                    </div>
                </div>

                <!-- === ITEMS === -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Items</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio neto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio con IVA</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Moneda</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal neto</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invoice->items as $item)
                                <tr>
                                    <td class="px-4 py-2 text-sm font-medium">{{ $item->item_name }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $item->description ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($item->unit_price * (1 + $invoice->vat_rate / 100), 2) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $item->currency }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-2 text-sm text-gray-500 text-center">No hay items cargados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- === DEDUCCIONES === -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Deducciones</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tasa (%)</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notas</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invoice->deductions as $deduction)
                                <tr>
                                    <td class="px-4 py-2 text-sm font-medium">{{ $deduction->concept }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $deduction->rate ? number_format($deduction->rate, 2) . '%' : '—' }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($deduction->amount, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $deduction->notes ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-sm text-gray-500 text-center">No hay deducciones cargadas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- ===== NOTAS DE CRÉDITO ===== -->
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Notas de Crédito</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nº Nota</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Neto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">IVA</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invoice->creditNotes as $note)
                                <tr>
                                    <td class="px-4 py-2 text-sm font-medium">{{ $note->credit_note_number }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $note->issue_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-sm">$ {{ number_format($note->amount, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        $ {{ number_format($note->vat_amount, 2) }}
                                        <span class="text-xs text-gray-500">({{ number_format($note->vat_rate, 2) }}%)</span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-red-600 font-bold">$ {{ number_format($note->total, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $note->reason ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $note->status_badge_class }}">
                                            {{ $note->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm space-x-2">
                                        <a href="{{ route('credit-notes.show', [$organization, $note]) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                        <a href="{{ route('credit-notes.edit', [$organization, $note]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-2 text-sm text-gray-500 text-center">No hay notas de crédito aplicadas.</td>
                                </tr>
                            @endforelse
                            @if($invoice->creditNotes->isNotEmpty())
                                <tr class="bg-gray-50 font-bold">
                                    <td colspan="4" class="px-4 py-2 text-sm text-right">Total notas de crédito (con IVA)</td>
                                    <td class="px-4 py-2 text-sm text-red-600">$ {{ number_format($invoice->total_credit_notes, 2) }}</td>
                                    <td colspan="3"></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- ===== PAGOS ===== -->
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-lg font-semibold text-gray-700">Pagos</h3>
                    @if($invoice->balance > 0)
                        <a href="{{ route('payments.create.for-invoice', [$organization, $invoice]) }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-1 px-3 rounded text-sm">
                            + Cargar Pago
                        </a>
                    @endif
                </div>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Medio de pago</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Referencia</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notas</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invoice->payments as $payment)
                                <tr>
                                    <td class="px-4 py-2 text-sm">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $payment->paymentMethod->name ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm font-medium">{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $payment->reference ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $payment->notes ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <a href="{{ route('payments.edit', [$organization, $payment]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                        <form action="{{ route('payments.destroy', [$organization, $payment]) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar este pago?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-2 text-sm text-gray-500 text-center">No hay pagos registrados.</td>
                                </tr>
                            @endforelse
                            @if($invoice->payments->isNotEmpty())
                                <tr class="bg-gray-50 font-bold">
                                    <td colspan="2" class="px-4 py-2 text-sm text-right">Total pagado</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($invoice->total_paid, 2) }}</td>
                                    <td colspan="3"></td>
                                </tr>
                                <tr class="bg-gray-50">
                                    <td colspan="2" class="px-4 py-2 text-sm text-right">Saldo pendiente</td>
                                    <td class="px-4 py-2 text-sm font-bold {{ $invoice->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ number_format($invoice->balance, 2) }}
                                    </td>
                                    <td colspan="3"></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if($invoice->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="text-sm text-gray-500 font-medium">Notas:</span>
                        <p class="text-sm text-gray-700">{{ $invoice->notes }}</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
