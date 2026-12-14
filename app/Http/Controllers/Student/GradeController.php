<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Consulter ses notes et sa moyenne par cours (CU20, BF21).
 */
class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $cours = $user->enrolledCourses()->with(['quizzes', 'assignments'])->get()->map(function ($course) use ($user) {
            $quiz = $course->quizzes->map(fn ($q) => [
                'titre' => $q->title,
                'type' => 'Quiz',
                'note' => optional($q->attempts()->where('user_id', $user->id)->first())->score,
                'sur' => 20,
            ]);

            $devoirs = $course->assignments->map(fn ($a) => [
                'titre' => $a->title,
                'type' => 'Devoir',
                'note' => optional($a->submissions()->where('user_id', $user->id)->first())->grade,
                'sur' => $a->max_score,
            ]);

            $notes = $quiz->concat($devoirs);

            // Moyenne sur 20 des évaluations notées
            $notees = $notes->filter(fn ($n) => $n['note'] !== null);
            $moyenne = $notees->isEmpty() ? null
                : round($notees->avg(fn ($n) => $n['note'] * 20 / $n['sur']), 2);

            return [
                'course' => $course,
                'notes' => $notes,
                'moyenne' => $moyenne,
                'progression' => $course->progressFor($user),
            ];
        });

        return view('student.grades.index', compact('cours'));
    }
}
