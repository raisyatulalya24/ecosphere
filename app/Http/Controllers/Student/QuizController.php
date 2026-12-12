<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function findQuiz(string $slug): array
    {
        $material = Material::visible()->where('slug', $slug)->firstOrFail();
        $quiz = Quiz::visible()->where('material_id', $material->id)->firstOrFail();

        return [$material, $quiz];
    }

    public function show(string $slug)
    {
        [$material, $quiz] = $this->findQuiz($slug);
        // Kunci jawaban & penjelasan tidak diambil sebelum submit (NFR-008)
        $questions = $quiz->questions()
            ->select('id', 'quiz_id', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'sort_order')
            ->get();

        return view('student.quiz.show', compact('material', 'quiz', 'questions'));
    }

    public function submit(Request $request, string $slug)
    {
        [$material, $quiz] = $this->findQuiz($slug);   // kuis nonaktif => 404, tidak menyimpan apa pun

        $request->validate([
            'answers' => 'nullable|array',
            'answers.*' => 'in:A,B,C,D',
        ], ['answers.*.in' => 'Pilihan jawaban tidak valid.']);

        $given = $request->input('answers', []);
        $questions = $quiz->questions()->get(['id', 'correct_option']);
        $total = $questions->count();

        $answers = [];
        $correct = 0;
        foreach ($questions as $q) {               // jawaban untuk pertanyaan lain diabaikan
            $choice = $given[$q->id] ?? null;      // tanpa jawaban = salah
            $answers[$q->id] = $choice;
            if ($choice === $q->correct_option) {
                $correct++;
            }
        }

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'score' => (int) round($correct / $total * 100),
            'correct_count' => $correct,
            'total_questions' => $total,
            'answers' => $answers,
        ]);

        return redirect()->route('quiz.result', $attempt->id);
    }

    public function result(Request $request, int $id)
    {
        $attempt = QuizAttempt::with('quiz.material:id,title,slug')
            ->where('user_id', $request->user()->id)->findOrFail($id);
        $questions = $attempt->quiz->questions()->get();
        $canRetry = Quiz::visible()->whereKey($attempt->quiz_id)->exists();

        return view('student.quiz.result', compact('attempt', 'questions', 'canRetry'));
    }
}
