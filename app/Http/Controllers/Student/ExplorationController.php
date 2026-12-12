<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Experiment;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class ExplorationController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;
        $tab = $request->query('tab') === 'kuis' ? 'kuis' : 'eksperimen';

        $experiments = Experiment::with('simulation:id,name')->where('user_id', $uid)
            ->orderByDesc('created_at')->orderByDesc('id')->get();
        $attempts = QuizAttempt::with('quiz:id,title')->where('user_id', $uid)
            ->orderByDesc('created_at')->orderByDesc('id')->get();

        $avg = $attempts->isEmpty() ? null : (int) round($attempts->avg('score'));

        return view('student.my.index', compact('tab', 'experiments', 'attempts', 'avg'));
    }
}
