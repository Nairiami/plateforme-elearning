<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestion des quiz par l'enseignant (CU11).
 */
class QuizController extends Controller
{
    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->isTaughtBy($request->user()), 403, 'Ce cours ne vous appartient pas.');
    }

    public function create(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('teacher.quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'integer', 'min:1'],
        ], [], ['title' => 'titre', 'duration' => 'durée']);

        $quiz = $course->quizzes()->create($data);

        return redirect()->route('teacher.quizzes.show', $quiz)
            ->with('success', 'Quiz créé. Ajoutez maintenant les questions.');
    }

    /** Page du quiz : questions + résultats des étudiants */
    public function show(Request $request, Quiz $quiz): View
    {
        $this->authorizeCourse($request, $quiz->course);

        $quiz->load(['course', 'questions.choices', 'attempts.user']);

        return view('teacher.quizzes.show', compact('quiz'));
    }

    public function destroy(Request $request, Quiz $quiz): RedirectResponse
    {
        $course = $quiz->course;
        $this->authorizeCourse($request, $course);
        $quiz->delete();

        return redirect()->route('teacher.courses.show', $course)->with('success', 'Quiz supprimé.');
    }

    /** Ajoute une question QCM avec ses choix ; correct = indice du bon choix */
    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeCourse($request, $quiz->course);

        $request->validate([
            'statement' => ['required', 'string'],
            'points' => ['required', 'integer', 'min:1'],
            'choices' => ['required', 'array', 'min:2'],
            'choices.0' => ['required', 'string'],
            'choices.1' => ['required', 'string'],
            'choices.*' => ['nullable', 'string', 'max:255'],
            'correct' => ['required', 'integer'],
        ], [], [
            'statement' => 'énoncé',
            'choices.0' => 'choix 1',
            'choices.1' => 'choix 2',
            'correct' => 'bonne réponse',
        ]);

        $correct = (int) $request->input('correct');
        if (blank($request->input("choices.$correct"))) {
            return back()->withInput()->withErrors(['correct' => 'La bonne réponse doit être un choix rempli.']);
        }

        $question = $quiz->questions()->create($request->only('statement', 'points'));

        foreach ($request->input('choices') as $i => $texte) {
            if (filled($texte)) {
                $question->choices()->create([
                    'text' => $texte,
                    'is_correct' => $i === $correct,
                ]);
            }
        }

        return back()->with('success', 'Question ajoutée.');
    }

    public function destroyQuestion(Request $request, Question $question): RedirectResponse
    {
        $this->authorizeCourse($request, $question->quiz->course);
        $question->delete();

        return back()->with('success', 'Question supprimée.');
    }
}
