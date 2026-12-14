<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Rendre un devoir (CU19). L'étudiant peut remplacer son fichier tant que la date limite n'est pas passée.
 */
class AssignmentController extends Controller
{
    private function authorizeAssignment(Request $request, Course $course, Assignment $assignment): void
    {
        abort_unless($assignment->course_id === $course->id, 404);
        abort_unless($course->hasStudent($request->user()), 403, 'Vous devez être inscrit à ce cours.');
    }

    public function show(Request $request, Course $course, Assignment $assignment): View
    {
        $this->authorizeAssignment($request, $course, $assignment);

        $rendu = $assignment->submissions()->where('user_id', $request->user()->id)->first();

        return view('student.assignments.show', compact('course', 'assignment', 'rendu'));
    }

    public function submit(Request $request, Course $course, Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $course, $assignment);

        // Règle métier : pas de dépôt après la date limite
        if (! $assignment->isOpen()) {
            return back()->withErrors(['file' => 'La date limite est dépassée : le dépôt est fermé.']);
        }

        $request->validate([
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,zip,rar,doc,docx,txt,php,html,css,js,sql'],
        ], [], ['file' => 'fichier']);

        $rendu = $assignment->submissions()->where('user_id', $request->user()->id)->first();

        if ($rendu && $rendu->grade !== null) {
            return back()->withErrors(['file' => 'Ce devoir est déjà corrigé : vous ne pouvez plus le modifier.']);
        }

        $chemin = $request->file('file')->store('submissions', 'public');

        if ($rendu) {
            Storage::disk('public')->delete($rendu->file_path);
            $rendu->update(['file_path' => $chemin]);
        } else {
            $assignment->submissions()->create([
                'user_id' => $request->user()->id,
                'file_path' => $chemin,
            ]);
        }

        return back()->with('success', 'Devoir déposé avec succès.');
    }
}
