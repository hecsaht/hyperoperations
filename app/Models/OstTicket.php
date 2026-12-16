<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstTicket extends Model
{
    protected $connection = 'osticket';
    protected $table = 'ticket';
    protected $primaryKey = 'ticket_id';
    public $timestamps = false;

    public function status()
    {
        return $this->belongsTo(OstTicketStatus::class, 'status_id', 'id');
    }
}
