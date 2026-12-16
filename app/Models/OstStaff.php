<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstStaff extends Model
{
    protected $connection = 'osticket';
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    public $timestamps = false;

    protected $fillable = [
        'staff_id', 'username', 'first_name', 'last_name', 'email',
        'active', 'isadmin', 'isvisible', 'created', 'updated',
        'phone', 'mobile'
    ];
}
