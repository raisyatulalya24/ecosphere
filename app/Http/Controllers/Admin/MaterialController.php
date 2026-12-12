<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Ecosystem, Material, Simulation};
use App\Support\Slugger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MaterialController extends Controller
{
    public function index()
    {
        return view('admin.materials.index', [
            'items' => Material::with(['category:id,name', 'ecosystem:id,name'])->withCount('quiz')
                ->orderBy('category_id')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    private function formData(Material $item): array
    {
        return [
            'item' => $item,
            'categories' => Category::orderBy('sort_order')->get(),
            'ecosystems' => Ecosystem::orderBy('name')->get(['id', 'name']),
            'simulations' => Simulation::with('ecosystem:id,name')->orderBy('ecosystem_id')->orderBy('sort_order')->get(['id', 'name', 'ecosystem_id']),
        ];
    }

    public function create()
    {
        return view('admin.materials.form', $this->formData(new Material(['is_active' => true, 'sort_order' => 0])));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'ecosystem_id' => 'nullable|exists:ecosystems,id',
            'simulation_id' => 'nullable|exists:simulations,id',
            'content' => 'required|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        // BR-16
        if (! empty($data['ecosystem_id'])) {
            $cat = Category::find($data['category_id']);
            if ($cat->slug !== Category::ECOSYSTEM_SLUG) {
                throw ValidationException::withMessages([
                    'category_id' => 'Materi yang terhubung ke ekosistem harus berkategori Ecosystems & Biodiversity.',
                ]);
            }
        }

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Slugger::unique(Material::class, $data['title']);
        $data['image_path'] = $request->hasFile('image') ? $request->file('image')->store('images', 'public') : null;
        unset($data['image']);
        Material::create($data);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.form', $this->formData($material));
    }

    public function update(Request $request, Material $material)
    {
        $data = $this->validated($request);
        if ($data['title'] !== $material->title) {
            $data['slug'] = Slugger::unique(Material::class, $data['title'], $material->id);
        }
        if ($request->hasFile('image')) {
            if ($material->image_path) {
                Storage::disk('public')->delete($material->image_path);
            }
            $data['image_path'] = $request->file('image')->store('images', 'public');
        }
        unset($data['image']);
        $material->update($data);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        if ($material->quiz()->exists()) {
            return back()->with('error', 'Materi tidak dapat dihapus karena memiliki kuis. Nonaktifkan materi ini sebagai gantinya.');
        }
        if ($material->image_path) {
            Storage::disk('public')->delete($material->image_path);
        }
        $material->delete();

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dihapus.');
    }
}
