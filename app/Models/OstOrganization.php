<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstOrganization extends Model
{
    protected $connection = 'osticket';
    protected $table = 'organization';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function cdata()
    {
        return $this->hasOne(OstOrganizationCdata::class, 'org_id', 'id');
    }
}
