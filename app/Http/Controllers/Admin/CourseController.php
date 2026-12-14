<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Modération des cours par l'administrateur (CU7).
 */
class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::with(['teacher', 'category'])->withCount(['students', 'discussions'])->latest()->paginate(15),
        ]);
    }

    /** Masquer / réafficher un cours dans le catalogue */
    public function toggle(Course $course): RedirectResponse
    {
        $course->update(['is_hidden' => ! $course->is_hidden]);

        return back()->with('success', $course->is_hidden ? 'Cours masqué du catalogue.' : 'Cours réaffiché dans le catalogue.');
    }
}
