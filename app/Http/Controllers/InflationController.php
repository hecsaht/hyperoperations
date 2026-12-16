<?php

namespace App\Http\Controllers;

use App\Models\InflationRate;
use Illuminate\Http\Request;

class InflationController extends Controller
{
    public function index(Request $request)
    {
        // Año seleccionado (por defecto el año actual)
        $year = $request->input('year', now()->year);
    
        // Obtener índices del año seleccionado
        $rates = InflationRate::where('year', $year)
            ->orderBy('month')
            ->get();
    
        // Crear array con todos los meses del año
        $months = [];
        for ($month = 1; $month <= 12; $month++) {
            $key = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            $months[$key] = [
                'year' => $year,
                'month' => $month,
                'rate' => null,
                'source' => null,
                'exists' => false,
                'id' => null,
            ];
        }
    
        foreach ($rates as $rate) {
            $key = $rate->year . '-' . str_pad($rate->month, 2, '0', STR_PAD_LEFT);
            if (isset($months[$key])) {
                $months[$key]['rate'] = $rate->rate;
                $months[$key]['source'] = $rate->source;
                $months[$key]['exists'] = true;
                $months[$key]['id'] = $rate->id;
            }
        }
    
        // ===== CÁLCULO ACUMULADO CORREGIDO =====
        $accumulated = null;
        $startCalc = $request->input('start_date');
        $endCalc = $request->input('end_date');
    
        if ($startCalc && $endCalc) {
            $start = \Carbon\Carbon::parse($startCalc);
            $end = \Carbon\Carbon::parse($endCalc);
    
            $ratesInRange = InflationRate::where(function ($query) use ($start, $end) {
                $startYear = $start->year;
                $endYear = $end->year;
                $startMonth = $start->month;
                $endMonth = $end->month;
    
                if ($startYear == $endYear) {
                    $query->where('year', $startYear)
                          ->whereBetween('month', [$startMonth, $endMonth]);
                } else {
                    $query->where('year', $startYear)
                          ->where('month', '>=', $startMonth)
                          ->orWhere(function ($q) use ($startYear, $endYear) {
                              $q->whereBetween('year', [$startYear + 1, $endYear - 1]);
                          })
                          ->orWhere(function ($q) use ($endYear, $endMonth) {
                              $q->where('year', $endYear)
                                ->where('month', '<=', $endMonth);
                          });
                }
            })->orderBy('year')->orderBy('month')->get();
    
            $factor = 1;
            foreach ($ratesInRange as $r) {
                $factor *= (1 + $r->rate / 100);
            }
    
            $accumulated = [
                'factor' => $factor,
                'percentage' => ($factor - 1) * 100,
                'start' => $start,
                'end' => $end,
                'count' => $ratesInRange->count(),
            ];
        }
        // ===== FIN CÁLCULO ACUMULADO =====
    
        return view('inflation.index', compact('months', 'rates', 'accumulated', 'year'));
    }

    public function create(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('n'));
        return view('inflation.create', compact('year', 'month'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000',
            'month' => 'required|integer|min:1|max:12',
            'rate' => 'required|numeric|min:0',
            'source' => 'nullable|string|max:255',
        ]);

        // Verificar duplicado
        $exists = InflationRate::where('year', $validated['year'])
            ->where('month', $validated['month'])
            ->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['month' => 'Ya existe un índice para este mes/año.']);
        }

        InflationRate::create($validated);
        return redirect()->route('inflation.index')->with('success', 'Índice creado correctamente.');
    }

    public function edit(InflationRate $inflation)
    {
        return view('inflation.edit', compact('inflation'));
    }

    public function update(Request $request, InflationRate $inflation)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0',
            'source' => 'nullable|string|max:255',
        ]);

        $inflation->update($validated);
        return redirect()->route('inflation.index')->with('success', 'Índice actualizado.');
    }

    public function destroy(InflationRate $inflation)
    {
        $inflation->delete();
        return redirect()->route('inflation.index')->with('success', 'Índice eliminado.');
    }
}
