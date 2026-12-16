<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $table = 'organizations';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id', 'name', 'manager', 'manager_id', 'status', 'status_text',
        'domain', 'extra', 'created', 'updated'
    ];

    // ===== RELACIONES =====

    /**
     * Relación con los datos adicionales (CDATA)
     */
    public function cdata()
    {
        return $this->hasOne(OrganizationCdata::class, 'org_id', 'id');
    }

    /**
     * Relación con el staff que actúa como manager de la organización
     */
    public function managerStaff()
    {
        return $this->belongsTo(Staff::class, 'manager_id', 'id');
    }

    /**
     * Relación con los tickets de la organización
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'organization_id', 'id');
    }

    /**
     * Relación con las facturas de la organización
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Relación con las notas de crédito de la organización
     */
    public function creditNotes()
    {
        return $this->hasMany(CreditNote::class);
    }

    /**
     * Relación con los gastos asociados a la organización
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // ===== ATRIBUTOS CALCULADOS =====

    /**
     * Obtener el estado financiero de la organización
     */
    public function getFinancialStatusAttribute()
    {
        $invoices = $this->invoices;
        $count = $invoices->count();

        if ($count === 0) {
            return [
                'status' => 'sin_facturas',
                'label' => 'Sin facturas',
                'badge' => 'bg-gray-100 text-gray-800',
            ];
        }

        $hasOverdue = $invoices->filter(function ($inv) {
            return $inv->balance > 0 && $inv->due_date && $inv->due_date->isPast();
        })->isNotEmpty();

        if ($hasOverdue) {
            return [
                'status' => 'pagos_pendientes_vencidos',
                'label' => 'Pagos pendientes vencidos',
                'badge' => 'bg-red-100 text-red-800',
            ];
        }

        $hasPending = $invoices->filter(function ($inv) {
            return $inv->balance > 0;
        })->isNotEmpty();

        if ($hasPending) {
            return [
                'status' => 'pagos_pendientes',
                'label' => 'Pagos pendientes',
                'badge' => 'bg-yellow-100 text-yellow-800',
            ];
        }

        return [
            'status' => 'pagos_al_dia',
            'label' => 'Pagos al día',
            'badge' => 'bg-green-100 text-green-800',
        ];
    }

    /**
     * URL para el enlace de finanzas
     */
    public function getFinancialUrlAttribute()
    {
        if ($this->invoices_count === 0) {
            return '#';
        }
        return route('invoices.index', $this);
    }

    /**
     * Determinar si el enlace de finanzas debe estar activo
     */
    public function getFinancialHasLinkAttribute()
    {
        return $this->invoices_count > 0;
    }

    /**
     * Mapeo de estados de la organización
     */
    public static function getStatusMap()
    {
        return [
            0 => 'Activa',
            1 => 'Inactiva',
            2 => 'Suspendida',
        ];
    }
}
