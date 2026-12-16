<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::with(['cdata', 'managerStaff', 'invoices.payments'])
            ->withCount('invoices')
            ->paginate(20);
        return view('organizations.index', compact('organizations'));
    }

    public function show(Request $request, Organization $organization)
    {
        $organization->load(['cdata', 'managerStaff', 'invoices', 'creditNotes']);

        // ============================================================
        // COMBINAR FACTURAS Y NOTAS DE CRÉDITO EN UNA SOLA COLECCIÓN
        // ============================================================
        $items = collect();

        foreach ($organization->invoices as $invoice) {
            $items->push([
                'type' => 'invoice',
                'type_label' => 'Factura',
                'type_badge' => 'bg-blue-100 text-blue-800',
                'id' => $invoice->id,
                'number' => $invoice->invoice_number,
                'date' => $invoice->issue_date,
                'total' => $invoice->total_with_vat,
                'status' => $invoice->status,
                'status_label' => $invoice->status_label,
                'status_badge_class' => $invoice->status_badge_class,
                'model' => $invoice,
                'url' => route('invoices.show', [$organization, $invoice]),
                'edit_url' => route('invoices.edit', [$organization, $invoice]),
                'payments_url' => $invoice->balance > 0
                    ? route('payments.create.for-invoice', [$organization, $invoice])
                    : null,
            ]);
        }

        foreach ($organization->creditNotes as $note) {
            $items->push([
                'type' => 'credit_note',
                'type_label' => 'Nota de Crédito',
                'type_badge' => 'bg-red-100 text-red-800',
                'id' => $note->id,
                'number' => $note->credit_note_number,
                'date' => $note->issue_date,
                'total' => -$note->total, // Negativo porque resta
                'status' => $note->status,
                'status_label' => $note->status_label,
                'status_badge_class' => $note->status_badge_class,
                'model' => $note,
                'url' => route('credit-notes.show', [$organization, $note]),
                'edit_url' => route('credit-notes.edit', [$organization, $note]),
                'payments_url' => null,
            ]);
        }

        // ============================================================
        // ORDENAMIENTO
        // ============================================================
        $sort = $request->input('sort', 'date');
        $direction = $request->input('direction', 'desc');

        $validSorts = ['type', 'number', 'date', 'total', 'status'];
        if (!in_array($sort, $validSorts)) {
            $sort = 'date';
        }
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        $items = $items->sortBy(function ($item) use ($sort) {
            switch ($sort) {
                case 'type':
                    return $item['type'];
                case 'number':
                    return $item['number'];
                case 'date':
                    return $item['date']->timestamp;
                case 'total':
                    return $item['total'];
                case 'status':
                    return $item['status'];
                default:
                    return $item['date']->timestamp;
            }
        }, SORT_REGULAR, $direction === 'desc')->values();

        // ============================================================
        // PAGINACIÓN MANUAL
        // ============================================================
        $page = (int) $request->input('page', 1);
        $perPage = 20;

        $paginated = new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // ============================================================
        // RESÚMENES PARA EL ENCABEZADO
        // ============================================================
        $totalFacturado = $organization->invoices->sum('total_with_vat');
        $totalNotasCredito = $organization->creditNotes
            ->where('status', 'applied')
            ->sum(function ($note) {
                return $note->total;
            });
        $totalCobrado = $organization->invoices->sum('total_paid');
        $saldoTotal = $organization->invoices->sum('balance');

        return view('organizations.show', compact(
            'organization',
            'paginated',
            'sort',
            'direction',
            'totalFacturado',
            'totalNotasCredito',
            'totalCobrado',
            'saldoTotal'
        ));
    }
}
