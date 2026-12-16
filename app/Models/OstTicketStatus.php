<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstTicketStatus extends Model
{
    protected $connection = 'osticket';
    protected $table = 'ticket_status';
    protected $primaryKey = 'id';
    public $timestamps = false;
}
