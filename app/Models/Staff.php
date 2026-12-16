<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id', 'username', 'first_name', 'last_name', 'email',
        'active', 'isadmin', 'isvisible', 'created', 'updated',
        'phone', 'mobile', 'hire_date', 'base_salary', 'technician_level_id'
    ];

    protected $casts = [
        'hire_date' => 'date',
        'active' => 'boolean',
        'isadmin' => 'boolean',
        'isvisible' => 'boolean',
    ];

    // ===== RELACIONES =====

    public function technicianLevel()
    {
        return $this->belongsTo(TechnicianLevel::class);
    }

    public function salaryItems()
    {
        return $this->hasMany(StaffSalaryItem::class);
    }

    public function salaryHistory()
    {
        return $this->hasMany(SalaryHistory::class, 'staff_id', 'id');
    }

    // Conceptos que se suman al sueldo base (S.A.C., antigüedad, etc.)
    public function salaryBaseConcepts()
    {
        return $this->hasMany(SalaryBaseConcept::class, 'staff_id', 'id');
    }

    // Conceptos de descuento (Jubilación, Obra Social, etc.)
    public function salaryDeductionConcepts()
    {
        return $this->hasMany(SalaryDeductionConcept::class, 'staff_id', 'id');
    }

    // Aportes del empleador
    public function salaryEmployeeConcepts()
    {
        return $this->hasMany(SalaryEmployeeConcept::class, 'staff_id', 'id');
    }

    // ===== ATRIBUTOS CALCULADOS =====

    public function getSeniorityAttribute()
    {
        if (!$this->hire_date) return 0;
        return \Carbon\Carbon::parse($this->hire_date)->diffInYears(now());
    }

    public function getVacationWeeksAttribute()
    {
        $years = $this->seniority;
        if ($years < 5) return 2;
        $extra = floor(($years - 5) / 5);
        return min(2 + $extra, 5);
    }

    public function getTotalSalaryAttribute()
    {
        $base = $this->base_salary ?? 0;
        $itemsTotal = $this->salaryItems->sum('amount');
        return $base + $itemsTotal;
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'staff_id', 'id');
    }

    public function getFullNameAttribute()
        {
        $firstName = $this->first_name ?? '';
        $lastName = $this->last_name ?? '';
        $fullName = trim($firstName . ' ' . $lastName);
        return !empty($fullName) ? $fullName : ($this->username ?? 'Sin nombre');
    }
}
