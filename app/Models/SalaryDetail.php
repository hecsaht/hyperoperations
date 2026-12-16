<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryDetail extends Model
{
    protected $fillable = [
        'salary_employee_id', 'salary_concept_id', 'calculated_amount'
    ];

    protected $casts = [
        'calculated_amount' => 'decimal:2',
    ];

    public function salaryEmployee()
    {
        return $this->belongsTo(SalaryEmployee::class);
    }

    public function salaryConcept()
    {
        return $this->belongsTo(SalaryConcept::class);
    }
}
