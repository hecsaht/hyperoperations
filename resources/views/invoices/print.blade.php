<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Facturas - {{ $organization->name }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header .logo {
            height: 50px;
        }
        .header .company {
            text-align: right;
        }
        .header .company h1 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }
        .header .company p {
            margin: 2px 0;
            font-size: 9px;
            color: #666;
        }
        .title {
            text-align: center;
            margin-bottom: 15px;
        }
        .title h2 {
            margin: 0;
            font-size: 16px;
            color: #2c3e50;
        }
        .title p {
            margin: 2px 0;
            font-size: 9px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 5px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 4px 5px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            background-color: #ecf0f1;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            font-size: 8px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Encabezado con logo y datos de la empresa -->
    <div class="header">
        <div>
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
            @endif
        </div>
        <div class="company">
            <h1>{{ $companyName }}</h1>
            <p>Listado de Facturas</p>
            <p>Organización: {{ $organization->name }}</p>
            <p>Fecha de impresión: {{ $printedAt->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- Título -->
    <div class="title">
        <h2>Facturas de {{ $organization->name }}</h2>
    </div>

    <!-- Tabla de facturas -->
    <table>
        <thead>
            <tr>
                <th>Nº Factura</th>
                <th>Fecha Emisión</th>
                <th class="text-right">Neto</th>
                <th class="text-right">IVA</th>
                <th class="text-right">Total con IVA</th>
                <th class="text-right">Deducciones</th>
                <th class="text-right">Total Pagado</th>
                <th class="text-right">Saldo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalNeto = 0;
                $totalIva = 0;
                $totalConIva = 0;
                $totalDeducciones = 0;
                $totalPagado = 0;
                $totalSaldo = 0;
            @endphp
            @forelse($invoices as $invoice)
                @php
                    $totalNeto += $invoice->subtotal;
                    $totalIva += $invoice->vat_amount;
                    $totalConIva += $invoice->total_with_vat;
                    $totalDeducciones += $invoice->total_deductions;
                    $totalPagado += $invoice->total_paid;
                    $totalSaldo += $invoice->balance;
                @endphp
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->issue_date->format('d/m/Y') }}</td>
                    <td class="text-right">$ {{ number_format($invoice->subtotal, 2) }}</td>
                    <td class="text-right">$ {{ number_format($invoice->vat_amount, 2) }}</td>
                    <td class="text-right">$ {{ number_format($invoice->total_with_vat, 2) }}</td>
                    <td class="text-right">$ {{ number_format($invoice->total_deductions, 2) }}</td>
                    <td class="text-right">$ {{ number_format($invoice->total_paid, 2) }}</td>
                    <td class="text-right">$ {{ number_format($invoice->balance, 2) }}</td>
                    <td>{{ $invoice->status_label }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No hay facturas registradas.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" class="text-right">TOTALES:</td>
                <td class="text-right">$ {{ number_format($totalNeto, 2) }}</td>
                <td class="text-right">$ {{ number_format($totalIva, 2) }}</td>
                <td class="text-right">$ {{ number_format($totalConIva, 2) }}</td>
                <td class="text-right">$ {{ number_format($totalDeducciones, 2) }}</td>
                <td class="text-right">$ {{ number_format($totalPagado, 2) }}</td>
                <td class="text-right">$ {{ number_format($totalSaldo, 2) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Documento generado automáticamente por {{ $companyName }} - {{ $printedAt->format('d/m/Y H:i') }}
    </div>

</body>
</html>
