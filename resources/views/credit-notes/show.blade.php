@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Nota de Crédito {{ $creditNote->credit_note_number }}</h2>
                    <div>
                        <a href="{{ route('credit-notes.edit', [$organization, $creditNote]) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Editar</a>
                        <a href="{{ route('credit-notes.index', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <span class="text-sm text-gray-500">Organización</span>
                        <div class="font-medium">{{ $organization->name }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Factura aplicada</span>
                        <div class="font-medium">
                            <a href="{{ route('invoices.show', [$organization, $creditNote->invoice]) }}" class="text-blue-600 hover:underline">
                                {{ $creditNote->invoice->invoice_number ?? '—' }}
                            </a>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fecha de emisión</span>
                        <div class="font-medium">{{ $creditNote->issue_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Monto neto</span>
                        <div class="font-medium">$ {{ number_format($creditNote->amount, 2) }} {{ $creditNote->currency }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">IVA ({{ number_format($creditNote->vat_rate, 2) }}%)</span>
                        <div class="font-medium">$ {{ number_format($creditNote->vat_amount, 2) }} {{ $creditNote->currency }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Monto total (con IVA)</span>
                        <div class="font-bold text-red-600 text-lg">$ {{ number_format($creditNote->total, 2) }} {{ $creditNote->currency }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Motivo</span>
                        <div class="font-medium">{{ $creditNote->reason ?? '—' }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Estado</span>
                        <div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $creditNote->status_badge_class }}">
                                {{ $creditNote->status_label }}
                            </span>
                        </div>
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-sm text-gray-500">Notas</span>
                        <div class="font-medium">{{ $creditNote->notes ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
