<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Dépôt et suppression des ressources d'un chapitre : PDF, vidéo ou lien (CU10).
 */
class ResourceController extends Controller
{
    public function store(Request $request, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course->teacher_id === $request->user()->id, 403);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pdf,video,lien'],
            'file' => ['required_unless:type,lien', 'nullable', 'file', 'max:20480',
                $request->input('type') === 'pdf' ? 'mimes:pdf' : 'mimes:mp4,webm,ogg'],
            'url' => ['required_if:type,lien', 'nullable', 'url'],
        ], [], [
            'title' => 'titre',
            'file' => 'fichier',
            'url' => 'lien',
        ]);

        $path = $request->input('type') === 'lien'
            ? $request->input('url')
            : $request->file('file')->store('resources', 'public');

        $lesson->resources()->create([
            'title' => $request->input('title'),
            'type' => $request->input('type'),
            'path' => $path,
        ]);

        return back()->with('success', 'Ressource ajoutée.');
    }

    public function destroy(Request $request, Resource $resource): RedirectResponse
    {
        abort_unless($resource->lesson->course->teacher_id === $request->user()->id, 403);

        if ($resource->type !== 'lien') {
            Storage::disk('public')->delete($resource->path);
        }
        $resource->delete();

        return back()->with('success', 'Ressource supprimée.');
    }
}
