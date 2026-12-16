<?php

namespace App\Http\Controllers;

use App\Models\CreditNote;
use App\Models\Invoice;
use App\Models\Organization;
use Illuminate\Http\Request;

class CreditNoteController extends Controller
{
    public function index(Organization $organization)
    {
        $creditNotes = CreditNote::with(['invoice'])
            ->where('organization_id', $organization->id)
            ->orderBy('issue_date', 'desc')
            ->paginate(20);

        return view('credit-notes.index', compact('organization', 'creditNotes'));
    }

    public function create(Organization $organization, Invoice $invoice = null)
    {
        $invoices = $organization->invoices()
            ->with(['payments', 'deductions', 'creditNotes'])
            ->get()
            ->filter(function ($inv) {
                return $inv->balance > 0;
            });

        return view('credit-notes.create', compact('organization', 'invoices', 'invoice'));
    }

    public function store(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'credit_note_number' => 'required|string|max:50|unique:credit_notes',
            'issue_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|size:3',
            'reason' => 'nullable|string|max:200',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,applied,cancelled',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        // Calcular el total con IVA de la nota
        $totalWithVat = $validated['amount'] * (1 + $validated['vat_rate'] / 100);

        // Validar que el monto total no supere el saldo pendiente
        if ($totalWithVat > $invoice->balance) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'El monto total de la nota de crédito (con IVA: $ ' . number_format($totalWithVat, 2) . ') no puede superar el saldo pendiente de la factura (Saldo: $ ' . number_format($invoice->balance, 2) . ')']);
        }

        $validated['organization_id'] = $organization->id;

        CreditNote::create($validated);

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Nota de crédito emitida exitosamente.');
    }

    public function show(Organization $organization, CreditNote $creditNote)
    {
        $creditNote->load(['invoice', 'organization']);
        return view('credit-notes.show', compact('organization', 'creditNote'));
    }

    public function edit(Organization $organization, CreditNote $creditNote)
    {
        $invoices = $organization->invoices()
            ->with(['payments', 'deductions', 'creditNotes'])
            ->get();

        return view('credit-notes.edit', compact('organization', 'creditNote', 'invoices'));
    }

    public function update(Request $request, Organization $organization, CreditNote $creditNote)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'credit_note_number' => 'required|string|max:50|unique:credit_notes,credit_note_number,' . $creditNote->id,
            'issue_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|size:3',
            'reason' => 'nullable|string|max:200',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,applied,cancelled',
        ]);

        $creditNote->update($validated);

        return redirect()
            ->route('invoices.show', [$organization, $creditNote->invoice])
            ->with('success', 'Nota de crédito actualizada.');
    }

    public function destroy(Organization $organization, CreditNote $creditNote)
    {
        $invoice = $creditNote->invoice;
        $creditNote->delete();

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Nota de crédito eliminada.');
    }
}
