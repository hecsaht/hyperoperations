<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    protected $fillable = [
        'organization_id', 'invoice_id', 'credit_note_number', 'issue_date',
        'amount', 'vat_rate', 'currency', 'reason', 'notes', 'status'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'amount' => 'decimal:2',
        'vat_rate' => 'decimal:2',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // ===== ATRIBUTOS CALCULADOS =====

    // Monto neto (sin IVA) — es el campo `amount`
    public function getNetAmountAttribute()
    {
        return $this->amount;
    }

    // Monto del IVA
    public function getVatAmountAttribute()
    {
        return $this->amount * ($this->vat_rate / 100);
    }

    // Monto total (con IVA)
    public function getTotalAttribute()
    {
        return $this->amount + $this->vat_amount;
    }

    // ===== ESTADO =====

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pendiente',
            'applied' => 'Aplicada',
            'cancelled' => 'Anulada',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'applied' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
        return $classes[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
