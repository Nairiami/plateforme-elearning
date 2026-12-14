<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Affiche le tableau de bord adapté au rôle de l'utilisateur connecté.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboards.admin', [
                'nbEtudiants' => User::where('role', 'etudiant')->count(),
                'nbEnseignants' => User::where('role', 'enseignant')->count(),
                'nbCours' => Course::count(),
                'nbInscriptions' => Enrollment::count(),
                'derniersUtilisateurs' => User::latest()->take(5)->get(),
            ]);
        }

        if ($user->isTeacher()) {
            $courses = $user->taughtCourses()->withCount(['lessons', 'students'])->latest()->get();

            return view('dashboards.enseignant', [
                'courses' => $courses,
                'nbEtudiants' => $courses->sum('students_count'),
                'rendusACorriger' => Submission::whereNull('grade')
                    ->whereHas('assignment.course', fn ($q) => $q->where('teacher_id', $user->id))
                    ->count(),
            ]);
        }

        // Étudiant
        $courses = $user->enrolledCourses()->with('teacher')->get();

        return view('dashboards.etudiant', [
            'courses' => $courses,
            'moyenneQuiz' => round((float) $user->quizAttempts()->avg('score'), 2),
            'nbQuiz' => $user->quizAttempts()->count(),
        ]);
    }
}
