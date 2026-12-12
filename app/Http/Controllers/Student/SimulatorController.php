<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Simulation;

class SimulatorController extends Controller
{
    public function index()
    {
        $simulations = Simulation::visible()->with('ecosystem:id,name,slug')
            ->orderByRaw('ecosystem_id is null')->orderBy('ecosystem_id')->orderBy('sort_order')->orderBy('id')->get();

        return view('student.simulators', [
            'groups' => $simulations->groupBy(fn ($s) => $s->ecosystem->name ?? 'Simulasi Umum'),
            'total' => $simulations->count(),
        ]);
    }

    public function show(string $slug)
    {
        $simulation = Simulation::visible()->with(['parameters', 'ecosystem:id,name,slug'])->where('slug', $slug)->firstOrFail();

        $params = $simulation->parameters->map(fn ($p) => [
            'key' => $p->param_key, 'label' => $p->label, 'unit' => $p->unit,
            'min' => $p->min_value, 'max' => $p->max_value,
            'step' => $p->step_value, 'default' => $p->default_value,
        ])->values();

        return view('student.simulator', compact('simulation', 'params'));
    }
}
