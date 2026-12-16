@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Notas de Crédito - {{ $organization->name }}</h2>
                    <div>
                        <a href="{{ route('credit-notes.create', $organization) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Nueva Nota de Crédito</a>
                        <a href="{{ route('organizations.show', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nº Nota</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Neto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IVA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motivo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($creditNotes as $note)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium">{{ $note->credit_note_number }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('invoices.show', [$organization, $note->invoice]) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $note->invoice->invoice_number ?? '—' }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $note->issue_date->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm">$ {{ number_format($note->amount, 2) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    $ {{ number_format($note->vat_amount, 2) }}
                                    <span class="text-xs text-gray-500">({{ number_format($note->vat_rate, 2) }}%)</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-red-600">$ {{ number_format($note->total, 2) }}</td>
                                <td class="px-6 py-4 text-sm">{{ $note->reason ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $note->status_badge_class }}">
                                        {{ $note->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('credit-notes.show', [$organization, $note]) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                    <a href="{{ route('credit-notes.edit', [$organization, $note]) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                    <form action="{{ route('credit-notes.destroy', [$organization, $note]) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('¿Eliminar?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">No hay notas de crédito registradas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $creditNotes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
