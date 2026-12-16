<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryConcept extends Model
{
    protected $fillable = [
        'name', 'type', 'calculation_type', 'value', 'default_value', 'sign', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'decimal:2',
        'default_value' => 'decimal:2',
    ];

    public function salaryDetails()
    {
        return $this->hasMany(SalaryDetail::class);
    }

    public function scopeBase($query)
    {
        return $query->where('type', 'base');
    }

    public function scopeBaseAddition($query)
    {
        return $query->where('type', 'base_addition');
    }

    public function scopeDeduction($query)
    {
        return $query->where('type', 'deduction');
    }

    public function scopeEmployer($query)
    {
        return $query->where('type', 'employer');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
