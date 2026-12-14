<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Gestion des cours par l'enseignant (CU9).
 */
class CourseController extends Controller
{
    /** Vérifie que le cours appartient bien à l'enseignant connecté */
    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->teacher_id === $request->user()->id, 403, 'Ce cours ne vous appartient pas.');
    }

    public function index(Request $request): View
    {
        $courses = $request->user()->taughtCourses()
            ->with('category')
            ->withCount(['lessons', 'students'])
            ->latest()
            ->paginate(10);

        return view('teacher.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('teacher.courses.form', [
            'course' => new Course(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCourse($request);
        $data['teacher_id'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course = Course::create($data);

        return redirect()->route('teacher.courses.show', $course)
            ->with('success', 'Cours créé. Ajoutez maintenant ses chapitres.');
    }

    /** Page de gestion d'un cours : chapitres, ressources, étudiants */
    public function show(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        $course->load([
            'category', 'lessons.resources', 'students', 'announcements',
            'quizzes' => fn ($q) => $q->withCount(['questions', 'attempts']),
            'assignments' => fn ($q) => $q->withCount('submissions'),
        ]);

        return view('teacher.courses.show', compact('course'));
    }

    public function edit(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('teacher.courses.form', [
            'course' => $course,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $this->validateCourse($request);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Cours modifié.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();

        return redirect()->route('teacher.courses.index')->with('success', 'Cours supprimé.');
    }

    private function validateCourse(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:2048'],
        ], [], [
            'title' => 'titre',
            'category_id' => 'catégorie',
        ]);
    }
}
