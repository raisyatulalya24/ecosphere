<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Ecosystem, Experiment, Material, Quiz, QuizAttempt, User};

class DashboardController extends Controller
{
    /** FR-028: hanya angka agregat (BR-04). */
    public function index()
    {
        $stats = [
            'Pengguna Student' => User::where('role', 'student')->count(),
            'Ekosistem' => Ecosystem::count(),
            'Materi' => Material::count(),
            'Kuis' => Quiz::count(),
            'Total percobaan kuis' => QuizAttempt::count(),
            'Total eksperimen' => Experiment::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
