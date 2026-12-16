<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Staff;
use App\Models\Organization;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with(['staff', 'organization'])
            ->orderBy('expense_date', 'desc')
            ->paginate(20);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $staff = Staff::all();
        $organizations = Organization::all();
        return view('expenses.create', compact('staff', 'organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'concept' => 'required|string|max:200',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'expense_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,approved,rejected,paid',
            'notes' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto creado exitosamente.');
    }

    public function show(Expense $expense)
    {
        $expense->load(['staff', 'organization']);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $staff = Staff::all();
        $organizations = Organization::all();
        return view('expenses.edit', compact('expense', 'staff', 'organizations'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'organization_id' => 'nullable|exists:organizations,id',
            'concept' => 'required|string|max:200',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'expense_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,approved,rejected,paid',
            'notes' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto actualizado.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto eliminado.');
    }
}
