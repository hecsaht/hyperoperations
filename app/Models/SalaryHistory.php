<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    protected $table = 'salary_history';

    protected $fillable = [
        'staff_id', 'year', 'month', 'base_salary', 'gross_salary',
        'total_deductions', 'net_salary', 'employer_contributions', 'details'
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'employer_contributions' => 'decimal:2',
        'details' => 'array',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'id');
    }

    // Obtener el mes en formato texto
    public function getMonthNameAttribute()
    {
        return \Carbon\Carbon::createFromDate($this->year, $this->month, 1)->translatedFormat('F Y');
    }
}
