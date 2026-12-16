<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceDeduction extends Model
{
    protected $fillable = [
        'invoice_id', 'concept', 'rate', 'amount', 'notes'
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
