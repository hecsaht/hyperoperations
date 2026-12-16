<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = [
        'id', 'number', 'organization_id', 'status_id', 'created', 'updated', 'closed'
    ];
    protected $casts = [
        'created' => 'datetime',
        'updated' => 'datetime',
        'closed' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function status()
    {
        return $this->belongsTo(TicketStatus::class, 'status_id');
    }

    // Scope para filtrar por rango de fechas (created)
    public function scopeCreatedBetween($query, $start, $end)
    {
        return $query->whereBetween('created', [$start, $end]);
    }

    // Scope para tickets abiertos (estado no cerrado ni resuelto)
    public function scopeOpen($query)
    {
        return $query->whereHas('status', function ($q) {
            $q->whereIn('state', ['open', 'pending', 'in_progress']);
        });
    }
}
