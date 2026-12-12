<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimulationParameter extends Model
{
    public $timestamps = false;

    protected $fillable = ['simulation_id', 'param_key', 'label', 'unit', 'min_value',
        'max_value', 'step_value', 'default_value'];

    protected function casts(): array
    {
        return [
            'min_value' => 'float', 'max_value' => 'float',
            'step_value' => 'float', 'default_value' => 'float',
        ];
    }

    public function simulation() { return $this->belongsTo(Simulation::class); }
}
