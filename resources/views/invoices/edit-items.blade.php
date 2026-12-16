@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Editar Items - {{ $invoice->invoice_number }}</h2>
                    <div>
                        @if($previousInvoice)
                            <form method="POST" action="{{ route('invoices.copy-previous', [$organization, $invoice]) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">Copiar de factura anterior</button>
                            </form>
                        @endif
                        <a href="{{ route('invoices.show', [$organization, $invoice]) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('invoices.update-items', [$organization, $invoice]) }}" id="invoiceForm">
                    @csrf
                    @method('PUT')

                    <!-- ===== ITEMS ===== -->
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Items</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200" id="itemsTable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio neto</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Precio con IVA ({{ number_format($invoice->vat_rate, 2) }}%)</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Moneda</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="itemsContainer" class="bg-white divide-y divide-gray-200">
                                @forelse($items as $index => $item)
                                    <tr class="item-row" data-index="{{ $index }}">
                                        <td class="px-4 py-2">
                                            <input type="text" name="items[{{ $index }}][item_name]" value="{{ old("items.{$index}.item_name", $item->item_name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" name="items[{{ $index }}][description]" value="{{ old("items.{$index}.description", $item->description) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][unit_price]" value="{{ old("items.{$index}.unit_price", $item->unit_price) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm price-net" required>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" class="w-full rounded-md border-gray-300 bg-gray-100 text-sm price-gross" value="{{ number_format($item->unit_price * (1 + $invoice->vat_rate / 100), 2) }}" readonly disabled>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][quantity]" value="{{ old("items.{$index}.quantity", $item->quantity) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" name="items[{{ $index }}][currency]" value="{{ old("items.{$index}.currency", $item->currency ?? 'ARS') }}" maxlength="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <button type="button" class="remove-item bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- No hay fila fija, se creará dinámicamente con JS -->
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <button type="button" id="addItem" class="mt-2 bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">+ Agregar item</button>

                    <hr class="my-6">

                    <!-- ===== DEDUCCIONES ===== -->
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Deducciones (retenciones)</h3>
                    <div id="deductionsContainer">
                        @forelse($deductions as $index => $deduction)
                            <div class="deduction-row grid grid-cols-1 md:grid-cols-5 gap-4 mb-2 p-2 border border-gray-200 rounded" data-index="{{ $index }}">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Concepto</label>
                                    <input type="text" name="deductions[{{ $index }}][concept]" value="{{ old("deductions.{$index}.concept", $deduction->concept) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Tasa (%)</label>
                                    <input type="number" step="0.01" name="deductions[{{ $index }}][rate]" value="{{ old("deductions.{$index}.rate", $deduction->rate) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Monto</label>
                                    <input type="number" step="0.01" name="deductions[{{ $index }}][amount]" value="{{ old("deductions.{$index}.amount", $deduction->amount) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Notas</label>
                                    <input type="text" name="deductions[{{ $index }}][notes]" value="{{ old("deductions.{$index}.notes", $deduction->notes) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-deduction bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
                                </div>
                            </div>
                        @empty
                            <!-- No hay fila fija, se creará dinámicamente con JS -->
                        @endforelse
                    </div>
                    <button type="button" id="addDeduction" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">+ Agregar deducción</button>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar items y deducciones</button>
                        <a href="{{ route('invoices.show', [$organization, $invoice]) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== FUNCIÓN PRECIO CON IVA =====
    function updateGrossPrice(netInput) {
        const row = netInput.closest('tr');
        const grossInput = row.querySelector('.price-gross');
        const vatRate = parseFloat('{{ $invoice->vat_rate }}') || 0;
        const net = parseFloat(netInput.value) || 0;
        grossInput.value = (net * (1 + vatRate / 100)).toFixed(2);
    }

    document.querySelectorAll('.price-net').forEach(function(input) {
        input.addEventListener('input', function() { updateGrossPrice(this); });
        updateGrossPrice(input);
    });

    // ===== ITEMS =====
    // Contar ítems existentes en el DOM
    let existingItems = document.querySelectorAll('.item-row').length;
    let itemCounter = existingItems;

    const itemsContainer = document.getElementById('itemsContainer');

    function createItemRow(index) {
        const row = document.createElement('tr');
        row.className = 'item-row';
        row.dataset.index = index;
        row.innerHTML = `
            <td class="px-4 py-2">
                <input type="text" name="items[${index}][item_name]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
            </td>
            <td class="px-4 py-2">
                <input type="text" name="items[${index}][description]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
            </td>
            <td class="px-4 py-2">
                <input type="number" step="0.01" name="items[${index}][unit_price]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm price-net" required>
            </td>
            <td class="px-4 py-2">
                <input type="text" class="w-full rounded-md border-gray-300 bg-gray-100 text-sm price-gross" readonly disabled>
            </td>
            <td class="px-4 py-2">
                <input type="number" step="0.01" name="items[${index}][quantity]" value="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
            </td>
            <td class="px-4 py-2">
                <input type="text" name="items[${index}][currency]" value="ARS" maxlength="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
            </td>
            <td class="px-4 py-2 text-center">
                <button type="button" class="remove-item bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
            </td>
        `;
        return row;
    }

    // Si no hay items, crear el primero
    if (existingItems === 0) {
        const firstRow = createItemRow(0);
        itemsContainer.appendChild(firstRow);
        itemCounter = 1;

        // Agregar eventos a la primera fila
        firstRow.querySelector('.price-net').addEventListener('input', function() {
            updateGrossPrice(this);
        });
        firstRow.querySelector('.remove-item').addEventListener('click', function() {
            if (document.querySelectorAll('.item-row').length > 1) {
                this.closest('tr').remove();
            } else {
                alert('Debe haber al menos un item.');
            }
        });
    }

    // Botón agregar item
    document.getElementById('addItem').addEventListener('click', function(e) {
        e.preventDefault();
        const idx = itemCounter++;
        const row = createItemRow(idx);
        itemsContainer.appendChild(row);

        row.querySelector('.price-net').addEventListener('input', function() {
            updateGrossPrice(this);
        });
        row.querySelector('.remove-item').addEventListener('click', function() {
            if (document.querySelectorAll('.item-row').length > 1) {
                this.closest('tr').remove();
            } else {
                alert('Debe haber al menos un item.');
            }
        });
    });

    // Eliminar items existentes
    document.querySelectorAll('.remove-item').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
            } else {
                alert('Debe haber al menos un item.');
            }
        });
    });

    // ===== DEDUCCIONES =====
    let existingDeductions = document.querySelectorAll('.deduction-row').length;
    let deductionCounter = existingDeductions;

    const deductionsContainer = document.getElementById('deductionsContainer');

    function createDeductionRow(index) {
        const row = document.createElement('div');
        row.className = 'deduction-row grid grid-cols-1 md:grid-cols-5 gap-4 mb-2 p-2 border border-gray-200 rounded';
        row.dataset.index = index;
        row.innerHTML = `
            <div>
                <label class="block text-xs font-medium text-gray-700">Concepto</label>
                <input type="text" name="deductions[${index}][concept]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700">Tasa (%)</label>
                <input type="number" step="0.01" name="deductions[${index}][rate]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700">Monto</label>
                <input type="number" step="0.01" name="deductions[${index}][amount]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700">Notas</label>
                <input type="text" name="deductions[${index}][notes]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
            </div>
            <div class="flex items-end">
                <button type="button" class="remove-deduction bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
            </div>
        `;
        return row;
    }

    // Si no hay deducciones, crear la primera
    if (existingDeductions === 0) {
        const firstRow = createDeductionRow(0);
        deductionsContainer.appendChild(firstRow);
        deductionCounter = 1;

        firstRow.querySelector('.remove-deduction').addEventListener('click', function() {
            if (document.querySelectorAll('.deduction-row').length > 1) {
                this.closest('.deduction-row').remove();
            } else {
                alert('Debe haber al menos una deducción.');
            }
        });
    }

    // Botón agregar deducción
    document.getElementById('addDeduction').addEventListener('click', function(e) {
        e.preventDefault();
        const idx = deductionCounter++;
        const row = createDeductionRow(idx);
        deductionsContainer.appendChild(row);

        row.querySelector('.remove-deduction').addEventListener('click', function() {
            if (document.querySelectorAll('.deduction-row').length > 1) {
                this.closest('.deduction-row').remove();
            } else {
                alert('Debe haber al menos una deducción.');
            }
        });
    });

    // Eliminar deducciones existentes
    document.querySelectorAll('.remove-deduction').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const row = this.closest('.deduction-row');
            if (document.querySelectorAll('.deduction-row').length > 1) {
                row.remove();
            } else {
                alert('Debe haber al menos una deducción.');
            }
        });
    });
});
</script>
@endsection
