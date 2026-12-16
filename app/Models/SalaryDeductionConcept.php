<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryDeductionConcept extends Model
{
    protected $table = 'salary_deduction_concepts';

    protected $fillable = [
        'staff_id', 'salary_concept_id', 'amount', 'is_percentage', 'is_active'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_percentage' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    public function salaryConcept()
    {
        return $this->belongsTo(SalaryConcept::class);
    }
}
