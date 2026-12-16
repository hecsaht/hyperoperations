<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceDeduction;
use App\Models\Organization;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function index(Organization $organization)
    {
        $invoices = $organization->invoices()->orderBy('issue_date', 'desc')->get();
        return view('invoices.index', compact('organization', 'invoices'));
    }

    public function create(Organization $organization)
    {
        return view('invoices.create', compact('organization'));
    }

    public function store(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:50|unique:invoices',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'sent_date' => 'nullable|date',
            'payment_date' => 'nullable|date',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $invoice = $organization->invoices()->create($validated);

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Factura creada exitosamente.');
    }

    public function show(Organization $organization, Invoice $invoice)
    {
        $invoice->load(['items', 'deductions']);
        return view('invoices.show', compact('organization', 'invoice'));
    }

    public function edit(Organization $organization, Invoice $invoice)
    {
        return view('invoices.edit', compact('organization', 'invoice'));
    }

    public function update(Request $request, Organization $organization, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:50|unique:invoices,invoice_number,' . $invoice->id,
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'vat_rate' => 'nullable|numeric|min:0|max:100',
            'sent_date' => 'nullable|date',
            'payment_date' => 'nullable|date',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $invoice->update($validated);

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Factura actualizada.');
    }

    public function destroy(Organization $organization, Invoice $invoice)
    {
        $invoice->delete();
        return redirect()
            ->route('organizations.show', $organization)
            ->with('success', 'Factura eliminada.');
    }

    // ===== GESTIÓN DE ITEMS =====

    public function editItems(Organization $organization, Invoice $invoice)
    {
        $items = $invoice->items;
        $deductions = $invoice->deductions;

        $previousInvoice = Invoice::where('organization_id', $organization->id)
            ->where('id', '<', $invoice->id)
            ->orderBy('id', 'desc')
            ->first();

        return view('invoices.edit-items', compact(
            'organization', 'invoice', 'items', 'deductions', 'previousInvoice'
        ));
    }

    /**
     * Actualiza los items y deducciones de una factura.
     */
    public function updateItems(Request $request, Organization $organization, Invoice $invoice)
    {
        // ===== DEPURACIÓN: Ver qué llega =====
        // Descomenta esta línea para depurar y ver qué datos llegan desde el formulario
        // dd($request->all());
        // =====================================

        // 1. Validar que los datos enviados sean arrays
        $request->validate([
            'items' => 'nullable|array',
            'deductions' => 'nullable|array',
        ]);

        // 2. Obtener los arrays y reindexarlos para evitar índices rotos
        $items = array_values($request->input('items', []));
        $deductions = array_values($request->input('deductions', []));

        // 3. Filtrar items válidos (nombre y precio/cantidad numéricos)
        $validItems = [];
        foreach ($items as $item) {
            if (
                isset($item['item_name']) && trim($item['item_name']) !== '' &&
                isset($item['unit_price']) && is_numeric($item['unit_price']) &&
                isset($item['quantity']) && is_numeric($item['quantity'])
            ) {
                $validItems[] = [
                    'item_name' => trim($item['item_name']),
                    'description' => $item['description'] ?? null,
                    'unit_price' => (float) $item['unit_price'],
                    'quantity' => (float) $item['quantity'],
                    'currency' => $item['currency'] ?? 'ARS',
                ];
            }
        }

        // 4. Filtrar deducciones válidas (concepto y monto)
        $validDeductions = [];
        foreach ($deductions as $deduction) {
            if (
                isset($deduction['concept']) && trim($deduction['concept']) !== '' &&
                isset($deduction['amount']) && is_numeric($deduction['amount'])
            ) {
                $validDeductions[] = [
                    'concept' => trim($deduction['concept']),
                    'rate' => isset($deduction['rate']) && is_numeric($deduction['rate']) ? (float) $deduction['rate'] : null,
                    'amount' => (float) $deduction['amount'],
                    'notes' => $deduction['notes'] ?? null,
                ];
            }
        }

        // 5. Eliminar los items y deducciones antiguos y guardar los nuevos
        $invoice->items()->delete();
        $invoice->deductions()->delete();

        foreach ($validItems as $itemData) {
            $invoice->items()->create($itemData);
        }

        foreach ($validDeductions as $deductionData) {
            $invoice->deductions()->create($deductionData);
        }

        // 6. Redirigir con mensaje de éxito
        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Items y deducciones actualizados correctamente. ' . count($validItems) . ' items guardados, ' . count($validDeductions) . ' deducciones guardadas.');
    }

    public function copyPrevious(Request $request, Organization $organization, Invoice $invoice)
    {
        $previousInvoice = Invoice::where('organization_id', $organization->id)
            ->where('id', '<', $invoice->id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$previousInvoice) {
            return redirect()
                ->route('invoices.edit-items', [$organization, $invoice])
                ->with('error', 'No hay factura anterior para copiar.');
        }

        // Copiar items
        foreach ($previousInvoice->items as $item) {
            $invoice->items()->create([
                'item_name' => $item->item_name,
                'description' => $item->description,
                'unit_price' => $item->unit_price,
                'quantity' => $item->quantity,
                'currency' => $item->currency,
            ]);
        }

        // Copiar deducciones
        foreach ($previousInvoice->deductions as $deduction) {
            $invoice->deductions()->create([
                'concept' => $deduction->concept,
                'rate' => $deduction->rate,
                'amount' => $deduction->amount,
                'notes' => $deduction->notes,
            ]);
        }

        return redirect()
            ->route('invoices.edit-items', [$organization, $invoice])
            ->with('success', 'Items y deducciones copiados de la factura anterior.');
    }

    public function printList(Organization $organization)
    {
        // Cargar facturas con sus relaciones para calcular totales
        $invoices = $organization->invoices()
            ->with(['payments', 'deductions', 'creditNotes'])
            ->orderBy('issue_date', 'desc')
            ->get();
    
        // Logo en base64 (para que DomPDF lo incruste)
        $logoPath = public_path('images/logo.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }
    
        $companyName = config('app.name', 'Hyperoperations');
        $printedAt = now();
    
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.print', compact(
            'organization',
            'invoices',
            'logoBase64',
            'companyName',
            'printedAt'
        ))->setPaper('a4', 'landscape');
    
        return $pdf->stream('facturas-' . $organization->id . '-' . now()->format('YmdHis') . '.pdf');
    }

}
