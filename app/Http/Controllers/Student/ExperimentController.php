<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Experiment;
use App\Models\Simulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExperimentController extends Controller
{
    /** FR-019: simpan eksperimen. Server memeriksa struktur, key, dan batas; tidak menghitung ulang hasil. */
    public function store(Request $request, string $slug)
    {
        $simulation = Simulation::visible()->with('parameters')->where('slug', $slug)->firstOrFail();
        $meta = $simulation->parameters->keyBy('param_key');

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'notes' => 'nullable|string|max:500',
            'parameters' => 'required|array',
            'result_summary' => 'required|array',
        ], [
            'title.required' => 'Judul eksperimen wajib diisi.',
            'title.max' => 'Judul maksimal 100 karakter.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $validator->after(function ($v) use ($request, $meta, $simulation) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $params = $request->input('parameters');
            $summary = $request->input('result_summary');

            $keys = array_keys($params);
            $expected = $meta->keys()->all();
            sort($keys);
            sort($expected);
            if ($keys !== $expected) {
                $v->errors()->add('parameters', 'Key parameter tidak sesuai dengan simulasi. Jalankan simulasi ulang lalu simpan.');
            } else {
                foreach ($params as $k => $val) {
                    $m = $meta[$k];
                    if (! is_int($val) && ! is_float($val)) {
                        $v->errors()->add('parameters', "Nilai parameter {$m->label} harus berupa angka.");
                    } elseif ($val < $m->min_value || $val > $m->max_value) {
                        $v->errors()->add('parameters', "Nilai {$m->label} harus antara {$m->min_value} dan {$m->max_value}.");
                    }
                }
            }

            if (array_is_list($summary) || ($summary['model'] ?? null) !== $simulation->slug) {
                $v->errors()->add('result_summary', 'Ringkasan hasil tidak valid atau tidak sesuai dengan simulasi.');
            } elseif (strlen(json_encode($summary)) > 2048) {
                $v->errors()->add('result_summary', 'Ringkasan hasil terlalu besar (maksimal 2 KB).');
            }
        });

        $data = $validator->validate();   // 422 (JSON) bila gagal; tidak ada data parsial

        $experiment = Experiment::create([
            'user_id' => $request->user()->id,      // dari sesi, bukan dari form
            'simulation_id' => $simulation->id,
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'parameters' => $data['parameters'],
            'result_summary' => $data['result_summary'],
        ]);

        return response()->json([
            'message' => 'Eksperimen berhasil disimpan.',
            'url' => route('experiments.show', $experiment->id),
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $experiment = Experiment::with('simulation.parameters')
            ->where('user_id', $request->user()->id)->findOrFail($id);

        return view('student.my.experiment', compact('experiment'));
    }

    public function destroy(Request $request, int $id)
    {
        $experiment = Experiment::where('user_id', $request->user()->id)->findOrFail($id);
        $experiment->delete();

        return redirect()->route('my.index')->with('success', 'Eksperimen dihapus.');
    }
}
