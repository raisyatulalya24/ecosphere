<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simulation;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SimulationController extends Controller
{
    public function index()
    {
        return view('admin.simulations.index', ['items' => Simulation::with(['parameters', 'ecosystem:id,name'])->orderByRaw('ecosystem_id is null')->orderBy('ecosystem_id')->orderBy('sort_order')->get()]);
    }

    public function edit(Simulation $simulation)
    {
        $simulation->load('parameters');

        return view('admin.simulations.edit', compact('simulation'));
    }

    /** FR-031: hanya deskripsi, label, satuan, default. Key/min/max/step terkunci. */
    public function update(Request $request, Simulation $simulation)
    {
        $simulation->load('parameters');
        $request->validate([
            'description' => 'required|string',
            'params' => 'required|array',
            'params.*.label' => 'required|string|max:100',
            'params.*.unit' => 'nullable|string|max:20',
            'params.*.default' => 'required|numeric',
        ]);

        $input = $request->input('params');
        foreach ($simulation->parameters as $p) {
            $d = $input[$p->id]['default'] ?? null;
            if ($d === null || $d < $p->min_value || $d > $p->max_value) {
                throw ValidationException::withMessages([
                    "params.{$p->id}.default" => "Nilai default {$p->label} harus antara {$p->min_value} dan {$p->max_value}.",
                ]);
            }
        }

        foreach ($simulation->parameters as $p) {
            $p->update([
                'label' => $input[$p->id]['label'],
                'unit' => $input[$p->id]['unit'] ?? null,
                'default_value' => $input[$p->id]['default'],
            ]);
        }
        $simulation->update(['description' => $request->input('description')]);

        return redirect()->route('admin.simulations.index')->with('success', 'Parameter simulasi diperbarui.');
    }
}
