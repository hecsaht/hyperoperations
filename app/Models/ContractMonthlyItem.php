<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractMonthlyItem extends Model
{
    protected $table = 'contract_monthly_items';

    protected $fillable = [
        'contract_id', 'month', 'item_name', 'description',
        'unit_price', 'currency', 'quantity', 'notes'
    ];

    protected $casts = [
        'month' => 'date',
        'unit_price' => 'decimal:2',
        'quantity' => 'decimal:2',
    ];

    public function contract()
    {
        return $this->belongsTo(OrganizationContract::class, 'contract_id');
    }

    // Formatear mes para mostrar
    public function getMonthLabelAttribute()
    {
        return $this->month->format('F Y');
    }
}
