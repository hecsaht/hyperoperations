@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Editar items - {{ $monthDate->format('F Y') }}</h2>
                    <a href="{{ route('organization-contracts.show', [$organization, $contract]) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Volver</a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <!-- Botón copiar del mes anterior -->
                @if($prevItems->isNotEmpty())
                    <form method="POST" action="{{ route('organization-contracts.copy-previous-month', [$organization, $contract, $monthDate->format('Y-m-d')]) }}" class="mb-4">
                        @csrf
                        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Usar mes anterior ({{ $prevItems->first()->month->format('F Y') }})
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('organization-contracts.update-month', [$organization, $contract, $monthDate->format('Y-m-d')]) }}">
                    @csrf @method('PUT')

                    <div id="itemsContainer">
                        @forelse($items as $index => $item)
                            <div class="item-row grid grid-cols-1 md:grid-cols-6 gap-4 mb-2 p-2 border border-gray-200 rounded">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Item</label>
                                    <input type="text" name="items[{{ $index }}][item_name]" value="{{ old("items.{$index}.item_name", $item->item_name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Descripción</label>
                                    <input type="text" name="items[{{ $index }}][description]" value="{{ old("items.{$index}.description", $item->description) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Precio unitario</label>
                                    <input type="number" step="0.01" name="items[{{ $index }}][unit_price]" value="{{ old("items.{$index}.unit_price", $item->unit_price) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Cantidad</label>
                                    <input type="number" step="0.01" name="items[{{ $index }}][quantity]" value="{{ old("items.{$index}.quantity", $item->quantity) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Moneda</label>
                                    <input type="text" name="items[{{ $index }}][currency]" value="{{ old("items.{$index}.currency", $item->currency) }}" maxlength="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-item bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
                                </div>
                            </div>
                        @empty
                            <div class="item-row grid grid-cols-1 md:grid-cols-6 gap-4 mb-2 p-2 border border-gray-200 rounded">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Item</label>
                                    <input type="text" name="items[0][item_name]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Descripción</label>
                                    <input type="text" name="items[0][description]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Precio unitario</label>
                                    <input type="number" step="0.01" name="items[0][unit_price]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Cantidad</label>
                                    <input type="number" step="0.01" name="items[0][quantity]" value="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700">Moneda</label>
                                    <input type="text" name="items[0][currency]" value="USD" maxlength="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-item bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <button type="button" id="addItem" class="mt-2 bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">+ Agregar item</button>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>
                        <a href="{{ route('organization-contracts.show', [$organization, $contract]) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let itemIndex = {{ $items->count() }}; // número de items existentes

        // Agregar item
        document.getElementById('addItem').addEventListener('click', function() {
            const container = document.getElementById('itemsContainer');
            const row = document.createElement('div');
            row.className = 'item-row grid grid-cols-1 md:grid-cols-6 gap-4 mb-2 p-2 border border-gray-200 rounded';
            row.innerHTML = `
                <div>
                    <label class="block text-xs font-medium text-gray-700">Item</label>
                    <input type="text" name="items[${itemIndex}][item_name]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Descripción</label>
                    <input type="text" name="items[${itemIndex}][description]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Precio unitario</label>
                    <input type="number" step="0.01" name="items[${itemIndex}][unit_price]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Cantidad</label>
                    <input type="number" step="0.01" name="items[${itemIndex}][quantity]" value="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700">Moneda</label>
                    <input type="text" name="items[${itemIndex}][currency]" value="USD" maxlength="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 text-sm" required>
                </div>
                <div class="flex items-end">
                    <button type="button" class="remove-item bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Eliminar</button>
                </div>
            `;
            container.appendChild(row);
            itemIndex++;

            // Agregar evento eliminar a la nueva fila
            row.querySelector('.remove-item').addEventListener('click', function() {
                row.remove();
            });
        });

        // Eliminar items existentes
        document.querySelectorAll('.remove-item').forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (document.querySelectorAll('.item-row').length > 1) {
                    this.closest('.item-row').remove();
                } else {
                    alert('Debe haber al menos un item.');
                }
            });
        });
    });
</script>
@endpush
