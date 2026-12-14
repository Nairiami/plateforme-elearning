<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Passer un quiz (CU18). Une seule tentative par quiz ; la note est calculée automatiquement.
 */
class QuizController extends Controller
{
    private function authorizeQuiz(Request $request, Course $course, Quiz $quiz): void
    {
        abort_unless($quiz->course_id === $course->id, 404);
        abort_unless($course->hasStudent($request->user()), 403, 'Vous devez être inscrit à ce cours.');
    }

    public function show(Request $request, Course $course, Quiz $quiz): View
    {
        $this->authorizeQuiz($request, $course, $quiz);

        $quiz->load('questions.choices');
        $tentative = $quiz->attempts()->where('user_id', $request->user()->id)->first();

        return view('student.quizzes.show', compact('course', 'quiz', 'tentative'));
    }

    public function submit(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($request, $course, $quiz);

        if ($quiz->attempts()->where('user_id', $request->user()->id)->exists()) {
            return back()->withErrors(['quiz' => 'Vous avez déjà passé ce quiz.']);
        }

        $reponses = $request->input('answers', []); // [question_id => choice_id]
        $score = $quiz->grade(is_array($reponses) ? $reponses : []);

        $quiz->attempts()->create([
            'user_id' => $request->user()->id,
            'score' => $score,
        ]);

        // On garde les réponses en session pour afficher le corrigé
        session()->flash('reponses', $reponses);

        return redirect()->route('student.quizzes.show', [$course, $quiz])
            ->with('success', "Quiz terminé ! Votre note : $score / 20");
    }
}
