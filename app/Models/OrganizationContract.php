<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationContract extends Model
{
    protected $table = 'organization_contracts';

    protected $fillable = [
        'organization_id', 'name', 'start_date', 'end_date', 'status', 'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function monthlyItems()
    {
        return $this->hasMany(ContractMonthlyItem::class, 'contract_id');
    }

    // Obtener items de un mes específico
    public function itemsForMonth($month)
    {
        return $this->monthlyItems()->where('month', $month)->get();
    }

    // Obtener todos los meses que tienen items (distintos)
    public function getMonthsWithItemsAttribute()
    {
        return $this->monthlyItems()
            ->distinct('month')
            ->orderBy('month')
            ->pluck('month');
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => 'Activo',
            'expired' => 'Vencido',
            'cancelled' => 'Cancelado',
        ];
        return $labels[$this->status] ?? $this->status;
    }
}
