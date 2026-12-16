<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationCdata extends Model
{
    protected $table = 'organization_cdata';
    protected $primaryKey = 'org_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'org_id', 'name', 'address', 'phone', 'website', 'notes'
    ];

    public $timestamps = true;

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'org_id', 'id');
    }
}
