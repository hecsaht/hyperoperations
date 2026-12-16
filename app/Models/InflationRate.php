<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InflationRate extends Model
{
    protected $fillable = ['year', 'month', 'rate', 'source'];

    // Devuelve el nombre del mes
    public function getMonthNameAttribute()
    {
        return \Carbon\Carbon::createFromDate($this->year, $this->month, 1)->translatedFormat('F');
    }

    // Devuelve el factor (1 + rate/100)
    public function getFactorAttribute()
    {
        return 1 + ($this->rate / 100);
    }
}
