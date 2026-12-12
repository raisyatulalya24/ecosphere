<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Quiz, QuizQuestion};
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    private const LOCK_MSG = 'Pertanyaan terkunci karena kuis ini sudah dikerjakan Student. Nonaktifkan kuis ini dan buat kuis lain bila isi perlu diubah.';

    private function rules(): array
    {
        return [
            'question' => 'required|string',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_option' => 'required|in:A,B,C,D',
            'explanation' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ];
    }

    public function store(Request $request, Quiz $quiz)
    {
        if ($quiz->isLocked()) {
            return back()->with('error', self::LOCK_MSG);
        }
        $quiz->questions()->create($request->validate($this->rules()));

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Pertanyaan ditambahkan.');
    }

    public function edit(QuizQuestion $question)
    {
        $quiz = $question->quiz;
        if ($quiz->isLocked()) {
            return redirect()->route('admin.quizzes.show', $quiz)->with('error', self::LOCK_MSG);
        }

        return view('admin.questions.form', compact('question', 'quiz'));
    }

    public function update(Request $request, QuizQuestion $question)
    {
        $quiz = $question->quiz;
        if ($quiz->isLocked()) {
            return redirect()->route('admin.quizzes.show', $quiz)->with('error', self::LOCK_MSG);
        }
        $question->update($request->validate($this->rules()));

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Pertanyaan diperbarui.');
    }

    public function destroy(QuizQuestion $question)
    {
        $quiz = $question->quiz;
        if ($quiz->isLocked()) {
            return back()->with('error', self::LOCK_MSG);
        }
        $question->delete();

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'Pertanyaan dihapus.');
    }
}
