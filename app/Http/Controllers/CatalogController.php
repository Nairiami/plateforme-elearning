<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Catalogue public des cours (CU16 : consulter le catalogue, rechercher un cours).
 */
class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('is_published', true)
            ->where('is_hidden', false)
            ->with(['teacher', 'category'])
            ->withCount(['lessons', 'students'])
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                  ->orWhere('description', 'like', '%'.$request->q.'%');
            }))
            ->when($request->filled('categorie'), fn ($q) => $q->where('category_id', $request->categorie))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('catalog.index', [
            'courses' => $courses,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless($course->is_published && ! $course->is_hidden, 404);

        $course->load(['teacher', 'category', 'lessons'])->loadCount('students');

        $estInscrit = $request->user()
            ? $course->students()->where('users.id', $request->user()->id)->exists()
            : false;

        return view('catalog.show', compact('course', 'estInscrit'));
    }
}
