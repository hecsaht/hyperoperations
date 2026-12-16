@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Detalle de Gasto</h2>
                    <div>
                        <a href="{{ route('expenses.edit', $expense) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Editar</a>
                        <a href="{{ route('expenses.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <span class="text-sm text-gray-500">Empleado</span>
                        <div class="font-medium">{{ $expense->staff->full_name }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Organización</span>
                        <div class="font-medium">{{ $expense->organization->name ?? '—' }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Concepto</span>
                        <div class="font-medium">{{ $expense->concept }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Monto</span>
                        <div class="font-medium">{{ number_format($expense->amount, 2) }} {{ $expense->currency }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fecha del gasto</span>
                        <div class="font-medium">{{ $expense->expense_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fecha de pago</span>
                        <div class="font-medium">{{ $expense->payment_date ? $expense->payment_date->format('d/m/Y') : '—' }}</div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Estado</span>
                        <div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $expense->status_badge_class }}">
                                {{ $expense->status_label }}
                            </span>
                        </div>
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-sm text-gray-500">Descripción</span>
                        <div class="font-medium">{{ $expense->description ?? '—' }}</div>
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-sm text-gray-500">Notas</span>
                        <div class="font-medium">{{ $expense->notes ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
