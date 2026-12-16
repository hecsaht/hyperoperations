<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::paginate(20);
        return view('payment-methods.index', compact('methods'));
    }

    public function create()
    {
        return view('payment-methods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:payment_methods',
            'code' => 'required|string|max:20|unique:payment_methods',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        PaymentMethod::create($validated);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Medio de pago creado.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:payment_methods,name,' . $paymentMethod->id,
            'code' => 'required|string|max:20|unique:payment_methods,code,' . $paymentMethod->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $paymentMethod->update($validated);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Medio de pago actualizado.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->payments()->count() > 0) {
            return back()->with('error', 'No se puede eliminar porque tiene pagos asociados.');
        }
        $paymentMethod->delete();
        return redirect()->route('payment-methods.index')
            ->with('success', 'Medio de pago eliminado.');
    }
}
