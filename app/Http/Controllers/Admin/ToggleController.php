<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Ecosystem, Material, Quiz};

class ToggleController extends Controller
{
    /** FR-034: aktif/nonaktif dari daftar. Data terkait tidak berubah (BR-06, BR-07). */
    public function toggle(string $type, int $id)
    {
        $model = ['ecosystems' => Ecosystem::class, 'materials' => Material::class, 'quizzes' => Quiz::class][$type] ?? null;
        abort_unless($model, 404);

        $item = $model::findOrFail($id);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', 'Status diubah menjadi '.($item->is_active ? 'aktif.' : 'nonaktif.'));
    }
}
