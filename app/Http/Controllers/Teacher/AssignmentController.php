<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Notifications\PlatformNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

/**
 * Gestion et correction des devoirs (CU12).
 */
class AssignmentController extends Controller
{
    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->isTaughtBy($request->user()), 403, 'Ce cours ne vous appartient pas.');
    }

    public function create(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('teacher.assignments.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'due_date' => ['required', 'date', 'after:now'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
        ], [], [
            'title' => 'titre',
            'instructions' => 'consigne',
            'due_date' => 'date limite',
            'max_score' => 'note maximale',
        ]);

        $assignment = $course->assignments()->create($data);

        // Notifier les étudiants inscrits
        Notification::send($course->students, new PlatformNotification(
            "Nouveau devoir dans « {$course->title} » : {$assignment->title}",
            route('student.assignments.show', [$course, $assignment])
        ));

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Devoir publié.');
    }

    /** Liste des rendus avec formulaire de notation */
    public function show(Request $request, Assignment $assignment): View
    {
        $this->authorizeCourse($request, $assignment->course);

        $assignment->load(['course.students', 'submissions.user']);

        return view('teacher.assignments.show', compact('assignment'));
    }

    public function destroy(Request $request, Assignment $assignment): RedirectResponse
    {
        $course = $assignment->course;
        $this->authorizeCourse($request, $course);
        $assignment->delete();

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Devoir supprimé.');
    }

    /** Noter un rendu (BF16) */
    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $assignment = $submission->assignment;
        $this->authorizeCourse($request, $assignment->course);

        $data = $request->validate([
            'grade' => ['required', 'numeric', 'min:0', 'max:'.$assignment->max_score],
            'feedback' => ['nullable', 'string'],
        ], [], ['grade' => 'note', 'feedback' => 'commentaire']);

        $submission->update($data);

        $submission->user->notify(new PlatformNotification(
            "Votre devoir « {$assignment->title} » a été corrigé : {$submission->grade} / {$assignment->max_score}",
            route('student.assignments.show', [$assignment->course_id, $assignment])
        ));

        return back()->with('success', 'Note enregistrée pour '.$submission->user->name.'.');
    }
}
