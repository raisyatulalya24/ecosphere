<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Material, Quiz};
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $items = Quiz::with('material:id,title')->withCount(['questions', 'attempts'])->orderBy('id')->get();

        return view('admin.quizzes.index', compact('items'));
    }

    public function create()
    {
        // FR-032: materi yang sudah punya kuis tidak muncul lagi
        $materials = Material::whereDoesntHave('quiz')->orderBy('title')->get(['id', 'title']);

        return view('admin.quizzes.form', ['item' => new Quiz(['is_active' => true]), 'materials' => $materials]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'material_id' => 'required|exists:materials,id|unique:quizzes,material_id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ], ['material_id.unique' => 'Materi ini sudah memiliki kuis.']);

        $quiz = Quiz::create($data);

        return redirect()->route('admin.quizzes.show', $quiz)
            ->with('success', 'Kuis dibuat. Tambahkan pertanyaan di bawah ini.');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load(['material:id,title', 'questions']);

        return view('admin.quizzes.show', ['quiz' => $quiz, 'locked' => $quiz->isLocked()]);
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('material:id,title');

        return view('admin.quizzes.form', ['item' => $quiz, 'materials' => collect()]);
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);
        $quiz->update($data);

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz)
    {
        if ($quiz->isLocked()) {
            return back()->with('error', 'Kuis tidak dapat dihapus karena sudah memiliki percobaan Student. Nonaktifkan kuis ini sebagai gantinya.');
        }
        $quiz->delete();   // pertanyaan ikut terhapus (CASCADE, hanya karena tanpa percobaan)

        return redirect()->route('admin.quizzes.index')->with('success', 'Kuis berhasil dihapus.');
    }
}
