<?php

namespace Database\Seeders;

use App\Models\Ecosystem;
use App\Models\Simulation;
use App\Support\Slugger;
use Illuminate\Database\Seeder;

class SimulationSeeder extends Seeder
{
    private const KEYS = [
        'logistic' => ['n0', 'r', 'k', 'h'],
        'predprey' => ['prey0', 'pred0', 'r', 'a'],
        'stock' => ['s0', 'inflow', 'outflow', 'decay'],
        'recovery' => ['h0', 'stress', 'tolerance', 'recovery'],
        'cycle' => ['base', 'amp', 'trend', 'threshold'],
    ];

    public function run(): void
    {
        // --- 2 simulasi khusus (rumus di file JS sendiri; PRD Bagian 9) ---
        $fc = Simulation::create([
            'name' => 'Food Chain Simulator', 'slug' => 'food-chain', 'sort_order' => 0,
            'description' => 'Amati bagaimana populasi produsen, herbivora, dan predator saling memengaruhi selama 20 langkah. Ubah populasi awal dan laju tumbuh produsen untuk melihat siapa yang bertahan dan siapa yang punah.',
        ]);
        $eb = Simulation::create([
            'name' => 'Ecosystem Balance Simulator', 'slug' => 'ecosystem-balance', 'sort_order' => 1,
            'description' => 'Pilih preset ekosistem (hutan hujan, gurun, atau tundra), lalu atur suhu dan ketersediaan air. Skor kesehatan dihitung dari seberapa jauh kondisi itu dari rentang idealnya.',
        ]);
        $custom = [
            [$fc, [['producer_initial', 'Populasi produsen awal', null, 100, 1000, 50, 500], ['herbivore_initial', 'Populasi herbivora awal', null, 10, 200, 10, 100],
                ['predator_initial', 'Populasi predator awal', null, 0, 50, 5, 10], ['producer_growth', 'Laju tumbuh produsen (g)', null, 0.05, 0.30, 0.05, 0.15]]],
            [$eb, [['preset', 'Preset ekosistem (0 Hutan Hujan, 1 Gurun, 2 Tundra)', null, 0, 2, 1, 0], ['temperature', 'Suhu', '°C', -30, 50, 1, 27], ['water', 'Ketersediaan air', '%', 0, 100, 1, 80]]],
        ];
        foreach ($custom as [$sim, $params]) {
            foreach ($params as [$k, $label, $unit, $min, $max, $step, $def]) {
                $sim->parameters()->create(['param_key' => $k, 'label' => $label, 'unit' => $unit,
                    'min_value' => $min, 'max_value' => $max, 'step_value' => $step, 'default_value' => $def]);
            }
        }

        // --- 50 simulasi berbasis mesin (10 per ekosistem) ---
        $data = require __DIR__.'/data/simulations.php';
        foreach ($data as $ecoSlug => $list) {
            $eco = Ecosystem::where('slug', $ecoSlug)->firstOrFail();
            foreach ($list as $i => $d) {
                $cfg = $d['cfg'];
                $rows = [];
                if ($d['kind'] === 'balance') {
                    $cfg['factors'] = [];
                    foreach ($d['params'] as [$key, $label, $unit, $min, $max, $step, $def, $lo, $hi, $tol]) {
                        $cfg['factors'][] = ['key' => $key, 'label' => $label, 'unit' => $unit, 'ideal' => [$lo, $hi], 'tol' => $tol];
                        $rows[] = [$key, $label, $unit, $min, $max, $step, $def];
                    }
                } else {
                    foreach (self::KEYS[$d['kind']] as $j => $key) {
                        [$label, $unit, $min, $max, $step, $def] = $d['params'][$j];
                        $rows[] = [$key, $label, $unit, $min, $max, $step, $def];
                    }
                }

                $sim = Simulation::create([
                    'name' => $d['name'], 'slug' => Slugger::unique(Simulation::class, $d['name']),
                    'ecosystem_id' => $eco->id, 'kind' => $d['kind'], 'config' => $cfg,
                    'sort_order' => $i + 1, 'description' => $d['desc'],
                ]);
                foreach ($rows as [$key, $label, $unit, $min, $max, $step, $def]) {
                    $sim->parameters()->create(['param_key' => $key, 'label' => $label, 'unit' => $unit,
                        'min_value' => $min, 'max_value' => $max, 'step_value' => $step, 'default_value' => $def]);
                }
            }
        }
    }
}
