@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Nueva Nota de Crédito - {{ $organization->name }}</h2>

                <form method="POST" action="{{ route('credit-notes.store', $organization) }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Factura a aplicar</label>
                            <select name="invoice_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                                <option value="">Seleccionar factura</option>
                                @foreach($invoices as $inv)
                                    <option value="{{ $inv->id }}" {{ (isset($invoice) && $invoice->id == $inv->id) || old('invoice_id') == $inv->id ? 'selected' : '' }}>
                                        {{ $inv->invoice_number }} - {{ $inv->issue_date->format('d/m/Y') }}
                                        (Saldo: $ {{ number_format($inv->balance, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('invoice_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Número de Nota de Crédito</label>
                            <input type="text" name="credit_note_number" value="{{ old('credit_note_number', 'NC-' . date('Ymd') . '-' . ($organization->id . rand(100, 999))) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('credit_note_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha de emisión</label>
                            <input type="date" name="issue_date" value="{{ old('issue_date', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('issue_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Monto neto (sin IVA)</label>
                            <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tasa de IVA (%)</label>
                            <input type="number" step="0.01" name="vat_rate" id="vat_rate" value="{{ old('vat_rate', 21.00) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('vat_rate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Monto total (con IVA)</label>
                            <input type="text" id="total_with_vat" class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm" readonly disabled value="0.00">
                            <span class="text-xs text-gray-500">Calculado automáticamente: Neto × (1 + IVA/100)</span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Moneda</label>
                            <input type="text" name="currency" value="{{ old('currency', 'ARS') }}" maxlength="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('currency') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Estado</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                                <option value="applied" {{ old('status') == 'applied' ? 'selected' : '' }}>Aplicada</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Anulada</option>
                            </select>
                            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Motivo</label>
                            <input type="text" name="reason" value="{{ old('reason') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" placeholder="Ej: Descuento por volumen, corrección de factura, etc.">
                            @error('reason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Notas</label>
                            <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">{{ old('notes') }}</textarea>
                            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>
                        <a href="{{ route('organizations.show', $organization) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var amountInput = document.getElementById('amount');
    var vatRateInput = document.getElementById('vat_rate');
    var totalInput = document.getElementById('total_with_vat');

    function updateTotal() {
        var amount = parseFloat(amountInput.value) || 0;
        var vatRate = parseFloat(vatRateInput.value) || 0;
        var total = amount * (1 + vatRate / 100);
        totalInput.value = total.toFixed(2);
    }

    amountInput.addEventListener('input', updateTotal);
    vatRateInput.addEventListener('input', updateTotal);
    updateTotal();
});
</script>
@endsection
