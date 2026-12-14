<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Espace étudiant : inscription (CU16), suivre un cours (CU17), progression (CU20).
 */
class CourseController extends Controller
{
    /** Vérifie que l'étudiant est inscrit au cours */
    private function authorizeEnrollment(Request $request, Course $course): void
    {
        $inscrit = $course->students()->where('users.id', $request->user()->id)->exists();
        abort_unless($inscrit, 403, 'Vous devez être inscrit à ce cours.');
    }

    /** S'inscrire à un cours */
    public function enroll(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->is_published && ! $course->is_hidden, 404);

        $request->user()->enrolledCourses()->syncWithoutDetaching([$course->id]);

        return redirect()->route('student.courses.show', $course)
            ->with('success', 'Inscription réussie ! Bon apprentissage.');
    }

    /** Liste de mes cours avec progression */
    public function index(Request $request): View
    {
        $courses = $request->user()->enrolledCourses()->with(['teacher', 'category'])->get();

        return view('student.courses.index', compact('courses'));
    }

    /** Page d'un cours : liste des chapitres et progression */
    public function show(Request $request, Course $course): View
    {
        $this->authorizeEnrollment($request, $course);

        $user = $request->user();
        $course->load(['teacher', 'lessons', 'announcements', 'quizzes', 'assignments']);
        $termines = $user->completedLessons()->pluck('lessons.id')->all();

        return view('student.courses.show', [
            'course' => $course,
            'termines' => $termines,
            'progression' => $course->progressFor($user),
            // Notes déjà obtenues : [quiz_id => score] et [assignment_id => rendu]
            'mesQuiz' => $user->quizAttempts()->pluck('score', 'quiz_id'),
            'mesRendus' => $user->submissions()->get()->keyBy('assignment_id'),
        ]);
    }

    /** Lire un chapitre et ses ressources */
    public function lesson(Request $request, Course $course, Lesson $lesson): View
    {
        $this->authorizeEnrollment($request, $course);
        abort_unless($lesson->course_id === $course->id, 404);

        $lesson->load('resources');
        $lessons = $course->lessons;
        $index = $lessons->search(fn ($l) => $l->id === $lesson->id);

        return view('student.courses.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'precedent' => $index > 0 ? $lessons[$index - 1] : null,
            'suivant' => $lessons[$index + 1] ?? null,
            'estTermine' => $request->user()->completedLessons()->where('lessons.id', $lesson->id)->exists(),
        ]);
    }

    /** Marquer un chapitre comme terminé (BF20) */
    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeEnrollment($request, $course);
        abort_unless($lesson->course_id === $course->id, 404);

        $request->user()->completedLessons()->syncWithoutDetaching([$lesson->id]);

        return back()->with('success', 'Chapitre marqué comme terminé. Progression : '
            .$course->progressFor($request->user()).' %');
    }
}
