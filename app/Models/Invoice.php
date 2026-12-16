<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    protected $fillable = [
        'organization_id', 'invoice_number', 'issue_date', 'due_date', 'vat_rate',
        'sent_date', 'payment_method', 'notes'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'sent_date' => 'date',
        'vat_rate' => 'decimal:2',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function deductions()
    {
        return $this->hasMany(InvoiceDeduction::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // ===== NUEVO: Relación con notas de crédito =====
    public function creditNotes()
    {
        return $this->hasMany(CreditNote::class);
    }

    // ===== ATRIBUTOS CALCULADOS =====

    public function getSubtotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });
    }

    public function getVatAmountAttribute()
    {
        return $this->subtotal * ($this->vat_rate / 100);
    }

    public function getTotalDeductionsAttribute()
    {
        return $this->deductions->sum('amount');
    }

    public function getTotalWithVatAttribute()
    {
        return $this->subtotal + $this->vat_amount;
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments->sum('amount');
    }

    // ===== NUEVO: Total de notas de crédito =====
    public function getTotalCreditNotesAttribute()
    {
        // Suma del total con IVA de las notas de crédito aplicadas
        return $this->creditNotes()
            ->where('status', 'applied')
            ->get()
            ->sum(function ($note) {
                return $note->total;
            });
    }

    // ===== SALDO ACTUALIZADO =====
    public function getBalanceAttribute()
    {
        return $this->total_with_vat
            - $this->total_deductions
            - $this->total_paid
            - $this->total_credit_notes;
    }

    // ===== ESTADO =====
    public function getStatusAttribute()
    {
        if ($this->payments()->count() > 0 || $this->total_credit_notes > 0) {
            if ($this->balance <= 0) {
                $maxPaymentDate = $this->payments()->max('payment_date');
                if ($this->due_date && $maxPaymentDate) {
                    if (is_string($maxPaymentDate)) {
                        $maxPaymentDate = Carbon::parse($maxPaymentDate);
                    }
                    if ($maxPaymentDate->gt($this->due_date)) {
                        return 'pagada_vencida';
                    }
                }
                return 'pagada';
            }
        }
        if ($this->due_date && $this->due_date->isPast()) {
            return 'vencida';
        }
        if ($this->sent_date) {
            return 'enviada';
        }
        return 'pendiente';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pagada' => 'Pagada',
            'pagada_vencida' => 'Pagada Vencida',
            'vencida' => 'Vencida',
            'enviada' => 'Enviada',
            'pendiente' => 'Pendiente',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pagada' => 'bg-green-100 text-green-800',
            'pagada_vencida' => 'bg-yellow-100 text-yellow-800',
            'vencida' => 'bg-red-100 text-red-800',
            'enviada' => 'bg-blue-100 text-blue-800',
            'pendiente' => 'bg-gray-100 text-gray-800',
        ];
        return $classes[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
