<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Organization $organization)
    {
        $invoices = $organization->invoices()->with('payments.paymentMethod')->orderBy('issue_date', 'desc')->get();
        return view('payments.index', compact('organization', 'invoices'));
    }

    public function create(Organization $organization, Invoice $invoice = null)
    {
        $paymentMethods = PaymentMethod::active()->get();
        $invoices = $organization->invoices()
            ->with('payments')
            ->get()
            ->filter(function ($inv) {
                return $inv->balance > 0;
            });

        return view('payments.create', compact('organization', 'invoices', 'invoice', 'paymentMethods'));
    }

    public function store(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'payment_date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        if ($validated['amount'] > $invoice->balance) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'El monto del pago no puede superar el saldo pendiente de la factura (Saldo: ' . number_format($invoice->balance, 2) . ')']);
        }

        $payment = Payment::create($validated);

        return redirect()
            ->route('invoices.show', [$organization, $payment->invoice])
            ->with('success', 'Pago registrado exitosamente.');
    }

    public function edit(Organization $organization, Payment $payment)
    {
        $paymentMethods = PaymentMethod::active()->get();
        return view('payments.edit', compact('organization', 'payment', 'paymentMethods'));
    }

    public function update(Request $request, Organization $organization, Payment $payment)
    {
        $validated = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'payment_date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $invoice = $payment->invoice;

        $otherPaymentsTotal = $invoice->payments()->where('id', '!=', $payment->id)->sum('amount');
        $newBalance = $invoice->total_with_vat - $invoice->total_deductions - ($otherPaymentsTotal + $validated['amount']);

        if ($newBalance < 0) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'El monto del pago supera el saldo pendiente de la factura.']);
        }

        $payment->update($validated);

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Pago actualizado.');
    }

    public function destroy(Organization $organization, Payment $payment)
    {
        $invoice = $payment->invoice;
        $payment->delete();

        return redirect()
            ->route('invoices.show', [$organization, $invoice])
            ->with('success', 'Pago eliminado.');
    }
}
