<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ecosystem;
use App\Models\Material;
use App\Models\Simulation;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        return view('home', [
            'categories' => Category::orderBy('sort_order')->get(),
            'ecosystems' => Ecosystem::active()->withCount(['simulations as sims_count' => fn ($q) => $q->where('is_active', true)])->orderBy('id')->get(),
            'simCount' => Simulation::visible()->count(),
        ]);
    }

    public function explore(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $q = trim((string) $request->query('q', ''));
        $current = null;
        $ecosystems = collect();
        $materials = collect();
        $general = collect();
        $withSims = ['simulations as sims_count' => fn ($q) => $q->where('is_active', true)];

        if ($q !== '') {                                   // FR-008 pencarian
            $like = '%'.addcslashes($q, '%_\\').'%';
            $ecosystems = Ecosystem::active()->withCount($withSims)->where('name', 'like', $like)->orderBy('name')->get();
            $materials = Material::visible()->with('category')->where('title', 'like', $like)->orderBy('title')->get();
        } elseif ($slug = $request->query('kategori')) {   // FR-007 pilih kategori
            $current = $categories->firstWhere('slug', $slug);
            abort_if(! $current, 404);

            if ($current->slug === Category::ECOSYSTEM_SLUG) {
                $ecosystems = Ecosystem::active()->withCount($withSims)->orderBy('id')->get();
                $general = Material::visible()->with('category')->where('category_id', $current->id)
                    ->whereNull('ecosystem_id')->orderBy('sort_order')->orderBy('id')->get();
            } else {
                $materials = Material::visible()->with('category')->where('category_id', $current->id)
                    ->orderBy('sort_order')->orderBy('id')->get();
            }
        } else {
            $ecosystems = Ecosystem::active()->withCount($withSims)->orderBy('id')->get();
        }

        return view('explore', compact('categories', 'current', 'q', 'ecosystems', 'materials', 'general'));
    }

    public function ecosystem(string $slug)
    {
        $ecosystem = Ecosystem::active()->where('slug', $slug)->firstOrFail();
        $materials = Material::visible()->where('ecosystem_id', $ecosystem->id)
            ->orderBy('sort_order')->orderBy('id')->get();

        $simulations = Simulation::active()->where('ecosystem_id', $ecosystem->id)->orderBy('sort_order')->orderBy('id')->get();

        return view('ecosystem', compact('ecosystem', 'materials', 'simulations'));
    }

    public function material(string $slug)
    {
        $material = Material::visible()->with(['category', 'ecosystem', 'simulation'])
            ->where('slug', $slug)->firstOrFail();
        $material->load(['quiz' => fn ($q) => $q->withCount('questions')]);

        $showSim = $material->simulation && $material->simulation->is_active;
        $quiz = $material->quiz;
        $showQuiz = $quiz && $quiz->is_active && $quiz->questions_count > 0;

        // FR-011 navigasi antarmateri dalam satu ekosistem / kategori
        $siblings = Material::visible()
            ->when($material->ecosystem_id,
                fn ($q) => $q->where('ecosystem_id', $material->ecosystem_id),
                fn ($q) => $q->where('category_id', $material->category_id)->whereNull('ecosystem_id'))
            ->orderBy('sort_order')->orderBy('id')->get(['id', 'title', 'slug']);
        $idx = $siblings->search(fn ($m) => $m->id === $material->id);
        $prev = $idx > 0 ? $siblings[$idx - 1] : null;
        $next = ($idx !== false && $idx < $siblings->count() - 1) ? $siblings[$idx + 1] : null;

        $pos = $idx === false ? 1 : $idx + 1;
        $total = max(1, $siblings->count());

        return view('material', compact('material', 'showSim', 'showQuiz', 'prev', 'next', 'siblings', 'pos', 'total'));
    }
}
