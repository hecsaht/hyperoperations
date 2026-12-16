<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketStatus extends Model
{
    protected $table = 'ticket_statuses';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['id', 'name', 'state'];
    public $timestamps = true;

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'status_id');
    }
}
