<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestion des chapitres d'un cours (CU10).
 */
class LessonController extends Controller
{
    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->teacher_id === $request->user()->id, 403, 'Ce cours ne vous appartient pas.');
    }

    public function create(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        $lesson = new Lesson(['position' => $course->lessons()->count() + 1]);

        return view('teacher.lessons.form', compact('course', 'lesson'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        $course->lessons()->create($this->validateLesson($request));

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Chapitre ajouté.');
    }

    public function edit(Request $request, Lesson $lesson): View
    {
        $course = $lesson->course;
        $this->authorizeCourse($request, $course);

        return view('teacher.lessons.form', compact('course', 'lesson'));
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->authorizeCourse($request, $lesson->course);

        $lesson->update($this->validateLesson($request));

        return redirect()->route('teacher.courses.show', $lesson->course)->with('success', 'Chapitre modifié.');
    }

    public function destroy(Request $request, Lesson $lesson): RedirectResponse
    {
        $course = $lesson->course;
        $this->authorizeCourse($request, $course);

        $lesson->delete();

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Chapitre supprimé.');
    }

    private function validateLesson(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'position' => ['required', 'integer', 'min:1'],
        ], [], [
            'title' => 'titre',
            'content' => 'contenu',
            'position' => 'ordre',
        ]);
    }
}
