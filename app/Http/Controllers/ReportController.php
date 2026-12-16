<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function ticketsByOrganization(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Obtener todos los estados
        $statuses = DB::connection('osticket')
            ->table('ticket_status')
            ->orderBy('name')
            ->get(['id', 'name', 'state']);

        $statusNames = $statuses->pluck('name')->toArray();

        // IDs de estados con state = 'open'
        $openStatusIds = $statuses->where('state', 'open')->pluck('id')->toArray();

        // Construir CASE statements dinámicos
        $caseStatements = [];
        foreach ($statuses as $status) {
            $alias = 'status_' . $status->name;
            $safeAlias = str_replace("'", "''", $alias);
            $caseStatements[] = "SUM(CASE WHEN t.status_id = {$status->id} THEN 1 ELSE 0 END) AS `{$safeAlias}`";
        }

        // Caso "Aún Abiertos"
        $stillOpenCase = '';
        if (!empty($openStatusIds)) {
            $idsList = implode(',', $openStatusIds);
            $stillOpenCase = "SUM(CASE WHEN t.status_id IN ({$idsList}) THEN 1 ELSE 0 END) AS still_open";
        } else {
            $stillOpenCase = "0 AS still_open";
        }

        // Construir SELECT completo
        $selectFields = [
            'o.id AS org_id',
            'o.name AS organization',
            'COUNT(t.ticket_id) AS total',
        ];
        $selectFields = array_merge($selectFields, $caseStatements);
        $selectFields[] = $stillOpenCase;

        $selectSql = implode(",\n    ", $selectFields);

        $query = "
            SELECT 
                {$selectSql}
            FROM ost_ticket t
            INNER JOIN ost_user u ON t.user_id = u.id
            INNER JOIN ost_organization o ON u.org_id = o.id
            WHERE DATE(t.created) BETWEEN ? AND ?
            GROUP BY o.id, o.name
            ORDER BY total DESC
        ";

        $results = DB::connection('osticket')->select($query, [$startDate, $endDate]);

        $reportData = [];
        foreach ($results as $row) {
            $rowData = [
                'organization' => $row->organization,
                'total' => $row->total,
                'still_open' => $row->still_open ?? 0,
            ];
            foreach ($statuses as $status) {
                $key = 'status_' . $status->name;
                $rowData[$key] = $row->$key ?? 0;
            }
            $reportData[] = $rowData;
        }

        // --- CALCULAR DATOS PARA EL RESUMEN ---
        $summaryData = [];
        $totalTickets = 0;
        $totalOrganizations = count($reportData); // organizaciones con tickets en el período

        foreach ($reportData as $row) {
            $totalTickets += $row['total'];
        }

        $summaryData['total_organizations'] = $totalOrganizations;
        $summaryData['total_tickets'] = $totalTickets;
        $summaryData['statuses'] = [];

        foreach ($statuses as $status) {
            $key = 'status_' . $status->name;
            $count = 0;
            foreach ($reportData as $row) {
                $count += $row[$key] ?? 0;
            }
            $summaryData['statuses'][] = [
                'name' => $status->name,
                'count' => $count,
                'percentage' => $totalTickets > 0 ? ($count / $totalTickets) * 100 : 0,
            ];
        }

        return view('reports.tickets_by_organization', compact(
            'reportData',
            'startDate',
            'endDate',
            'statusNames',
            'summaryData'
        ));
    }

    public function ticketsByStaff(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
    
        // 1. Obtener todos los staff activos
        $staffMembers = DB::connection('osticket')
            ->table('staff')
            ->where('isactive', 1)
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get(['staff_id', 'firstname', 'lastname', 'username']);
    
        // 2. Obtener IDs de estados abiertos (state='open') y cerrados (state='closed')
        $statuses = DB::connection('osticket')
            ->table('ticket_status')
            ->get(['id', 'state']);
    
        $openStatusIds = $statuses->where('state', 'open')->pluck('id')->toArray();
        $closedStatusIds = $statuses->where('state', 'closed')->pluck('id')->toArray();
    
        // 3. Para cada staff, contar tickets abiertos, cerrados y total en el rango
        $reportData = [];
        $totals = [
            'open' => 0,
            'closed' => 0,
            'total' => 0,
        ];
    
        foreach ($staffMembers as $staff) {
            // Consultar tickets del staff en el rango de fechas
            $ticketsQuery = DB::connection('osticket')
                ->table('ticket')
                ->where('staff_id', $staff->staff_id)
                ->whereBetween('created', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
    
            $openCount = 0;
            $closedCount = 0;
    
            if (!empty($openStatusIds)) {
                $openCount = (clone $ticketsQuery)->whereIn('status_id', $openStatusIds)->count();
            }
            if (!empty($closedStatusIds)) {
                $closedCount = (clone $ticketsQuery)->whereIn('status_id', $closedStatusIds)->count();
            }
    
            $total = $openCount + $closedCount;
    
            $reportData[] = [
                'staff_id' => $staff->staff_id,
                'fullname' => $staff->firstname . ' ' . $staff->lastname,
                'username' => $staff->username,
                'open' => $openCount,
                'closed' => $closedCount,
                'total' => $total,
            ];
    
            $totals['open'] += $openCount;
            $totals['closed'] += $closedCount;
            $totals['total'] += $total;
        }
    
        // Calcular tasa de resolución general
        $overallRate = $totals['total'] > 0 ? ($totals['closed'] / $totals['total']) * 100 : 0;
    
        // Ordenar por total de tickets descendente (opcional)
        usort($reportData, function ($a, $b) {
            return $b['total'] - $a['total'];
        });
    
        return view('reports.tickets_by_staff', compact(
            'reportData',
            'startDate',
            'endDate',
            'totals',
            'overallRate'
        ));
    }

    public function timeByStaff(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
    
        // ===== CONSULTA PRINCIPAL: Tiempos por miembro (en horas) =====
        // time_spent está en minutos, dividimos por 60 para obtener horas
        $sql = "
            SELECT
                a.staff_id,
                b.firstname,
                b.lastname,
                b.username,
                SUM(a.time_spent) / 60 as total_hours
            FROM ost_thread_entry a
            INNER JOIN ost_staff b ON a.staff_id = b.staff_id
            WHERE a.created BETWEEN ? AND ?
            AND a.time_spent > 0
            GROUP BY a.staff_id, b.firstname, b.lastname, b.username
            ORDER BY total_hours DESC
        ";
    
        $conn = DB::connection('osticket');
        $results = $conn->select($sql, [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ]);
    
        $reportData = [];
        $totals = [
            'total_hours' => 0,
            'members' => [],
        ];
    
        foreach ($results as $row) {
            // Para cada miembro, obtener el desglose por organización (en horas)
            $sqlOrgs = "
                SELECT
                    o.id as org_id,
                    o.name as org_name,
                    SUM(a.time_spent) / 60 as hours
                FROM ost_thread_entry a
                INNER JOIN ost_ticket t ON a.thread_id = t.ticket_id
                INNER JOIN ost_user u ON t.user_id = u.id
                INNER JOIN ost_organization o ON u.org_id = o.id
                WHERE a.staff_id = ?
                AND a.created BETWEEN ? AND ?
                AND a.time_spent > 0
                GROUP BY o.id, o.name
                ORDER BY hours DESC
            ";
    
            $orgs = $conn->select($sqlOrgs, [
                $row->staff_id,
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ]);
    
            $reportData[] = [
                'staff_id' => $row->staff_id,
                'fullname' => $row->firstname . ' ' . $row->lastname,
                'username' => $row->username,
                'total_hours' => $row->total_hours,
                'organizations' => array_map(function ($item) {
                    return [
                        'org_id' => $item->org_id,
                        'org_name' => $item->org_name,
                        'hours' => $item->hours,
                    ];
                }, $orgs),
            ];
    
            $totals['total_hours'] += $row->total_hours;
    
            foreach ($orgs as $org) {
                $key = $org->org_id;
                if (!isset($totals['members'][$key])) {
                    $totals['members'][$key] = [
                        'org_name' => $org->org_name,
                        'hours' => 0,
                    ];
                }
                $totals['members'][$key]['hours'] += $org->hours;
            }
        }
    
        // Ordenar organizaciones por horas
        foreach ($reportData as &$row) {
            usort($row['organizations'], function ($a, $b) {
                return $b['hours'] - $a['hours'];
            });
        }
    
        // Ordenar totals por horas descendente
        uasort($totals['members'], function ($a, $b) {
            return $b['hours'] - $a['hours'];
        });
    
        return view('reports.time_by_staff', compact(
            'reportData',
            'startDate',
            'endDate',
            'totals'
        ));
    }

    public function staffTickets(Request $request, $staffId)
    {
        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
    
        // Obtener información del staff
        $staff = DB::connection('osticket')
            ->table('staff')
            ->where('staff_id', $staffId)
            ->first();
    
        if (!$staff) {
            abort(404, 'Staff no encontrado');
        }
    
        // Consulta SQL directa con prefijo explícito
        $conn = DB::connection('osticket');
    
        $sql = "
            SELECT
                t.ticket_id as id,
                t.number,
                t.created,
                t.closed,
                ts.name as status_name,
                ts.state as status_state,
                o.name as organization_name,
                SUM(te.time_spent) / 60 as total_hours
            FROM ost_thread_entry te
            INNER JOIN ost_ticket t ON te.thread_id = t.ticket_id
            LEFT JOIN ost_user u ON t.user_id = u.id
            LEFT JOIN ost_organization o ON u.org_id = o.id
            LEFT JOIN ost_ticket_status ts ON t.status_id = ts.id
            WHERE te.staff_id = ?
            AND te.created BETWEEN ? AND ?
            GROUP BY t.ticket_id, t.number, t.created, t.closed, ts.name, ts.state, o.name
            ORDER BY t.created DESC
        ";
    
        $tickets = $conn->select($sql, [
            $staffId,
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ]);
    
        return view('reports.staff_tickets', compact(
            'staff',
            'tickets',
            'startDate',
            'endDate'
        ));
    }

    public function finanzas(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
    
        // ============================================================
        // 1. INGRESOS (pagos registrados en el período)
        // ============================================================
        $ingresosQuery = \App\Models\Payment::whereBetween('payment_date', [$startDate, $endDate]);
        $ingresos = $ingresosQuery->sum('amount');
        $ingresosDetalle = $ingresosQuery->get();
    
        // ============================================================
        // 2. PENDIENTES DE COBRO (facturas emitidas, no pagadas completamente)
        //    Considerando retenciones como parte del pago
        // ============================================================
        $invoices = \App\Models\Invoice::where('issue_date', '<=', $endDate)->get();
        $pendientesDetalle = [];
        $pendientes = 0;
        foreach ($invoices as $inv) {
            $totalPagado = $inv->payments->sum('amount');
            $totalRetenciones = $inv->deductions->sum('amount');
            $totalRecibido = $totalPagado + $totalRetenciones;
            $saldo = max(0, $inv->total_with_vat - $totalRecibido);
            if ($saldo > 0) {
                $pendientes += $saldo;
                $pendientesDetalle[] = [
                    'invoice' => $inv,
                    'saldo' => $saldo,
                    'pagado' => $totalPagado,
                    'retenciones' => $totalRetenciones,
                    'total_recibido' => $totalRecibido,
                ];
            }
        }
    
        // ============================================================
        // 3. EGRESOS (salarios + aportes + gastos en el período)
        //    FILTRAR POR MES/AÑO (year y month), NO por created_at
        // ============================================================
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
    
        // 3.1 Salarios pagados en el período (por año/mes)
        $salariosQuery = \App\Models\SalaryHistory::where(function ($query) use ($start, $end) {
            // Caso: mismo año
            if ($start->year == $end->year) {
                $query->where('year', $start->year)
                      ->whereBetween('month', [$start->month, $end->month]);
            } else {
                // Año de inicio
                $query->where(function ($q) use ($start) {
                    $q->where('year', $start->year)
                      ->where('month', '>=', $start->month);
                })
                // Años intermedios
                ->orWhere(function ($q) use ($start, $end) {
                    $q->whereBetween('year', [$start->year + 1, $end->year - 1]);
                })
                // Año de fin
                ->orWhere(function ($q) use ($end) {
                    $q->where('year', $end->year)
                      ->where('month', '<=', $end->month);
                });
            }
        });
    
        $salarios = $salariosQuery->sum('net_salary');
        $salariosDetalle = $salariosQuery->get();
    
        // 3.2 Aportes del empleador en el período (por año/mes)
        $aportesQuery = clone $salariosQuery; // Misma condición
        $aportes = $aportesQuery->sum('employer_contributions');
        $aportesDetalle = $aportesQuery->get();
    
        // 3.3 Gastos en el período (por fecha de gasto)
        $gastosQuery = \App\Models\Expense::whereBetween('expense_date', [$startDate, $endDate]);
        $gastos = $gastosQuery->sum('amount');
        $gastosDetalle = $gastosQuery->get();
    
        // ============================================================
        // 4. CALCULAR TOTALES
        // ============================================================
        $totalIngresos = $ingresos;
        $totalPendientes = $pendientes;
        $totalEgresos = $salarios + $aportes + $gastos;
        $balance = $totalIngresos - $totalEgresos;
    
        return view('reports.finanzas', compact(
            'startDate',
            'endDate',
            'totalIngresos',
            'totalPendientes',
            'totalEgresos',
            'balance',
            'ingresosDetalle',
            'pendientesDetalle',
            'salariosDetalle',
            'aportesDetalle',
            'gastosDetalle'
        ));
    }

    public function timeByOrganization(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
    
        // ============================================================
        // CONSULTA: Tiempos por organización
        // ============================================================
        $conn = DB::connection('osticket');
    
        $sql = "
            SELECT
                o.id as org_id,
                o.name as org_name,
                SUM(te.time_spent) / 60 as total_hours,
                COUNT(DISTINCT te.thread_id) as total_tickets,
                COUNT(DISTINCT te.staff_id) as total_staff
            FROM ost_thread_entry te
            INNER JOIN ost_ticket t ON te.thread_id = t.ticket_id
            INNER JOIN ost_user u ON t.user_id = u.id
            INNER JOIN ost_organization o ON u.org_id = o.id
            WHERE te.created BETWEEN ? AND ?
            AND te.time_spent > 0
            GROUP BY o.id, o.name
            ORDER BY total_hours DESC
        ";
    
        $results = $conn->select($sql, [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ]);
    
        // ============================================================
        // CALCULAR TOTALES
        // ============================================================
        $totals = [
            'total_hours' => 0,
            'total_tickets' => 0,
            'total_staff' => 0,
            'organizations' => 0,
        ];
    
        $reportData = [];
    
        foreach ($results as $row) {
            $reportData[] = [
                'org_id' => $row->org_id,
                'org_name' => $row->org_name,
                'total_hours' => $row->total_hours,
                'total_tickets' => $row->total_tickets,
                'total_staff' => $row->total_staff,
            ];
    
            $totals['total_hours'] += $row->total_hours;
            $totals['total_tickets'] += $row->total_tickets;
            $totals['total_staff'] += $row->total_staff;
            $totals['organizations']++;
        }
    
        return view('reports.time_by_organization', compact(
            'reportData',
            'startDate',
            'endDate',
            'totals'
        ));
    }

}
