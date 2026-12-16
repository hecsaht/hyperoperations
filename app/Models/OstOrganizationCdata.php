<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstOrganizationCdata extends Model
{
    protected $connection = 'osticket';
    protected $table = 'organization__cdata';
    protected $primaryKey = 'org_id';
    public $timestamps = false;

    public function organization()
    {
        return $this->belongsTo(OstOrganization::class, 'org_id', 'id');
    }
}
