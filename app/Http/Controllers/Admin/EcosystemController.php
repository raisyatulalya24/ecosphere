<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecosystem;
use App\Support\Slugger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EcosystemController extends Controller
{
    public function index()
    {
        return view('admin.ecosystems.index', [
            'items' => Ecosystem::withCount('materials')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.ecosystems.form', ['item' => new Ecosystem(['is_active' => true])]);
    }

    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|string|max:100|unique:ecosystems,name'.($id ? ",$id" : ''),
            'location' => 'nullable|string|max:200',
            'climate' => 'nullable|string|max:150',
            'temperature_range' => 'nullable|string|max:100',
            'description' => 'required|string',
            'characteristics' => 'required|string',
            'flora' => 'required|string',
            'fauna' => 'required|string',
            'environment_conditions' => 'required|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'required|boolean',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = Slugger::unique(Ecosystem::class, $data['name']);
        $data['image_path'] = $request->hasFile('image') ? $request->file('image')->store('images', 'public') : null;
        unset($data['image']);
        Ecosystem::create($data);

        return redirect()->route('admin.ecosystems.index')->with('success', 'Ekosistem berhasil ditambahkan.');
    }

    public function edit(Ecosystem $ecosystem)
    {
        return view('admin.ecosystems.form', ['item' => $ecosystem]);
    }

    public function update(Request $request, Ecosystem $ecosystem)
    {
        $data = $request->validate($this->rules($ecosystem->id));
        if ($data['name'] !== $ecosystem->name) {
            $data['slug'] = Slugger::unique(Ecosystem::class, $data['name'], $ecosystem->id);
        }
        if ($request->hasFile('image')) {
            if ($ecosystem->image_path) {
                Storage::disk('public')->delete($ecosystem->image_path);
            }
            $data['image_path'] = $request->file('image')->store('images', 'public');
        }
        unset($data['image']);
        $ecosystem->update($data);

        return redirect()->route('admin.ecosystems.index')->with('success', 'Ekosistem berhasil diperbarui.');
    }

    public function destroy(Ecosystem $ecosystem)
    {
        if ($ecosystem->materials()->exists() || $ecosystem->simulations()->exists()) {
            return back()->with('error', 'Ekosistem tidak dapat dihapus karena masih memiliki materi atau simulasi. Nonaktifkan ekosistem ini sebagai gantinya.');
        }
        if ($ecosystem->image_path) {
            Storage::disk('public')->delete($ecosystem->image_path);
        }
        $ecosystem->delete();

        return redirect()->route('admin.ecosystems.index')->with('success', 'Ekosistem berhasil dihapus.');
    }
}
