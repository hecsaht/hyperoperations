<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationContract;
use App\Models\ContractMonthlyItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrganizationContractController extends Controller
{
    public function index(Organization $organization)
    {
        $contracts = $organization->contracts()->orderBy('start_date', 'desc')->get();
        return view('organization-contracts.index', compact('organization', 'contracts'));
    }

    public function create(Organization $organization)
    {
        return view('organization-contracts.create', compact('organization'));
    }

    public function store(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,expired,cancelled',
            'notes' => 'nullable|string',
        ]);

        $contract = $organization->contracts()->create($validated);

        return redirect()
            ->route('organization-contracts.show', [$organization, $contract])
            ->with('success', 'Contrato creado exitosamente.');
    }

    public function show(Organization $organization, OrganizationContract $contract)
    {
        // Obtener todos los meses con items
        $months = $contract->monthlyItems()
            ->distinct('month')
            ->orderBy('month')
            ->pluck('month')
            ->map(function ($month) use ($contract) {
                return [
                    'month' => $month,
                    'items' => $contract->itemsForMonth($month),
                ];
            });

        // Último mes con items (para copiar al crear nuevo mes)
        $lastMonth = $months->isNotEmpty() ? $months->last()['month'] : null;

        return view('organization-contracts.show', compact('organization', 'contract', 'months', 'lastMonth'));
    }

    public function edit(Organization $organization, OrganizationContract $contract)
    {
        return view('organization-contracts.edit', compact('organization', 'contract'));
    }

    public function update(Request $request, Organization $organization, OrganizationContract $contract)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,expired,cancelled',
            'notes' => 'nullable|string',
        ]);

        $contract->update($validated);

        return redirect()
            ->route('organization-contracts.show', [$organization, $contract])
            ->with('success', 'Contrato actualizado.');
    }

    public function destroy(Organization $organization, OrganizationContract $contract)
    {
        $contract->delete();
        return redirect()
            ->route('organizations.show', $organization)
            ->with('success', 'Contrato eliminado.');
    }

    // ===== GESTIÓN DE ITEMS POR MES =====

    public function editMonth(Organization $organization, OrganizationContract $contract, $month)
    {
        $monthDate = Carbon::parse($month);
        $items = $contract->itemsForMonth($monthDate);

        // Obtener items del mes anterior (para copiar)
        $prevMonth = $monthDate->copy()->subMonth();
        $prevItems = $contract->itemsForMonth($prevMonth);

        return view('organization-contracts.edit-month', compact(
            'organization', 'contract', 'monthDate', 'items', 'prevItems'
        ));
    }

    public function updateMonth(Request $request, Organization $organization, OrganizationContract $contract, $month)
    {
        $monthDate = Carbon::parse($month);

        // Validar items: array con campos
        $validated = $request->validate([
            'items' => 'array',
            'items.*.item_name' => 'required|string|max:200',
            'items.*.description' => 'nullable|string',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.currency' => 'required|string|size:3',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.notes' => 'nullable|string',
        ]);

        // Eliminar items existentes del mes
        $contract->monthlyItems()->where('month', $monthDate)->delete();

        // Guardar nuevos items
        if (!empty($validated['items'])) {
            foreach ($validated['items'] as $itemData) {
                $contract->monthlyItems()->create([
                    'month' => $monthDate,
                    'item_name' => $itemData['item_name'],
                    'description' => $itemData['description'] ?? '',
                    'unit_price' => $itemData['unit_price'],
                    'currency' => $itemData['currency'],
                    'quantity' => $itemData['quantity'],
                    'notes' => $itemData['notes'] ?? '',
                ]);
            }
        }

        return redirect()
            ->route('organization-contracts.show', [$organization, $contract])
            ->with('success', "Items del mes {$monthDate->format('F Y')} actualizados.");
    }

    public function copyPreviousMonth(Organization $organization, OrganizationContract $contract, $month)
    {
        $monthDate = Carbon::parse($month);
        $prevMonth = $monthDate->copy()->subMonth();
        $prevItems = $contract->itemsForMonth($prevMonth);

        if ($prevItems->isEmpty()) {
            return redirect()
                ->route('organization-contracts.edit-month', [$organization, $contract, $month])
                ->with('error', 'No hay items en el mes anterior para copiar.');
        }

        // Eliminar items actuales del mes
        $contract->monthlyItems()->where('month', $monthDate)->delete();

        // Copiar items del mes anterior
        foreach ($prevItems as $item) {
            $contract->monthlyItems()->create([
                'month' => $monthDate,
                'item_name' => $item->item_name,
                'description' => $item->description,
                'unit_price' => $item->unit_price,
                'currency' => $item->currency,
                'quantity' => $item->quantity,
                'notes' => $item->notes,
            ]);
        }

        return redirect()
            ->route('organization-contracts.edit-month', [$organization, $contract, $month])
            ->with('success', 'Items copiados del mes anterior.');
    }
}
