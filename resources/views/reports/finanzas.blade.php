@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <h2 class="text-2xl font-bold mb-4">Reporte Financiero</h2>

                <!-- Filtro de fechas -->
                <form method="GET" action="{{ route('reports.finanzas') }}" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha inicio</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Filtrar</button>
                            <a href="{{ route('reports.finanzas') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- ======= TARJETAS DE RESUMEN ======= -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Resumen financiero</h3>
                    <div class="text-sm text-gray-500 mb-4">
                        Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Ingresos -->
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="text-sm text-green-600 font-medium">💰 Ingresos (cobrados)</div>
                            <div class="text-2xl font-bold text-green-800">$ {{ number_format($totalIngresos, 2) }}</div>
                            <div class="text-xs text-green-500">{{ count($ingresosDetalle) }} pagos registrados</div>
                        </div>

                        <!-- Pendientes -->
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <div class="text-sm text-yellow-600 font-medium">⏳ Pendientes de cobro</div>
                            <div class="text-2xl font-bold text-yellow-800">$ {{ number_format($totalPendientes, 2) }}</div>
                            <div class="text-xs text-yellow-500">{{ count($pendientesDetalle) }} facturas con saldo</div>
                        </div>

                        <!-- Egresos -->
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <div class="text-sm text-red-600 font-medium">💸 Egresos</div>
                            <div class="text-2xl font-bold text-red-800">$ {{ number_format($totalEgresos, 2) }}</div>
                            <div class="text-xs text-red-500">Salarios + Aportes + Gastos</div>
                        </div>

                        <!-- Balance -->
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="text-sm text-blue-600 font-medium">📊 Balance</div>
                            <div class="text-2xl font-bold {{ $balance >= 0 ? 'text-blue-800' : 'text-red-800' }}">
                                $ {{ number_format($balance, 2) }}
                            </div>
                            <div class="text-xs text-blue-500">Ingresos - Egresos</div>
                        </div>
                    </div>
                </div>

                <!-- ======= TABLA: INGRESOS ======= -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Detalle de Ingresos (cobrados)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Medio de pago</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($ingresosDetalle as $pago)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($pago->payment_date)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $pago->invoice->invoice_number ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm font-bold">$ {{ number_format($pago->amount, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $pago->paymentMethod->name ?? '—' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No hay ingresos en el período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="2" class="px-6 py-3 text-right text-sm">TOTAL:</td>
                                    <td class="px-6 py-3 text-sm">$ {{ number_format($totalIngresos, 2) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- ======= TABLA: PENDIENTES ======= -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Detalle de Pendientes de cobro</h3>
                    <div class="text-sm text-gray-500 mb-2">
                        Mostrando {{ count($pendientesDetalle) }} facturas con saldo pendiente
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organización</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pagado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retenciones</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Recibido</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Saldo</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pendientesDetalle as $item)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium">{{ $item['invoice']->invoice_number }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $item['invoice']->organization->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm">$ {{ number_format($item['invoice']->total_with_vat, 2) }}</td>
                                    <td class="px-6 py-4 text-sm">$ {{ number_format($item['pagado'], 2) }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($item['retenciones'] > 0)
                                            <span class="text-orange-600 font-medium">$ {{ number_format($item['retenciones'], 2) }}</span>
                                        @else
                                            $ 0.00
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        $ {{ number_format($item['total_recibido'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-red-600">
                                        $ {{ number_format($item['saldo'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-sm text-green-600 font-medium">
                                        ✅ No hay pendientes de cobro. Todas las facturas están al día.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="6" class="px-6 py-3 text-right text-sm">TOTAL PENDIENTE:</td>
                                    <td class="px-6 py-3 text-sm text-red-600">$ {{ number_format($totalPendientes, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- ======= TABLA: SALARIOS ======= -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Detalle de Salarios Pagados</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empleado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mes/Año</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sueldo Neto</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($salariosDetalle as $salario)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ $salario->staff->first_name ?? '' }} {{ $salario->staff->last_name ?? '' }}</td>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::createFromDate($salario->year, $salario->month, 1)->translatedFormat('F Y') }}</td>
                                    <td class="px-6 py-4 text-sm font-bold">$ {{ number_format($salario->net_salary, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">No hay salarios pagados en el período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="2" class="px-6 py-3 text-right text-sm">TOTAL:</td>
                                    <td class="px-6 py-3 text-sm">$ {{ number_format($salariosDetalle->sum('net_salary'), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- ======= TABLA: APORTES ======= -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Detalle de Aportes del Empleador</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empleado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mes/Año</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aportes</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($aportesDetalle as $aporte)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ $aporte->staff->first_name ?? '' }} {{ $aporte->staff->last_name ?? '' }}</td>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::createFromDate($aporte->year, $aporte->month, 1)->translatedFormat('F Y') }}</td>
                                    <td class="px-6 py-4 text-sm font-bold">$ {{ number_format($aporte->employer_contributions, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">No hay aportes en el período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="2" class="px-6 py-3 text-right text-sm">TOTAL:</td>
                                    <td class="px-6 py-3 text-sm">$ {{ number_format($aportesDetalle->sum('employer_contributions'), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- ======= TABLA: GASTOS ======= -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">📋 Detalle de Gastos</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Empleado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concepto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($gastosDetalle as $gasto)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($gasto->expense_date)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $gasto->staff->first_name ?? '' }} {{ $gasto->staff->last_name ?? '' }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $gasto->concept }}</td>
                                    <td class="px-6 py-4 text-sm font-bold">$ {{ number_format($gasto->amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No hay gastos en el período.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="3" class="px-6 py-3 text-right text-sm">TOTAL:</td>
                                    <td class="px-6 py-3 text-sm">$ {{ number_format($gastosDetalle->sum('amount'), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
