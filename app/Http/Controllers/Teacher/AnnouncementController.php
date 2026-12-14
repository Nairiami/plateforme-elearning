<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use App\Notifications\PlatformNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/**
 * Publication d'annonces aux étudiants d'un cours (CU13).
 */
class AnnouncementController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->isTaughtBy($request->user()), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ], [], ['title' => 'titre', 'content' => 'contenu']);

        $announcement = $course->announcements()->create($data);

        Notification::send($course->students, new PlatformNotification(
            "Annonce dans « {$course->title} » : {$announcement->title}",
            route('student.courses.show', $course)
        ));

        return back()->with('success', 'Annonce publiée et envoyée aux étudiants.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($announcement->course->isTaughtBy($request->user()), 403);
        $announcement->delete();

        return back()->with('success', 'Annonce supprimée.');
    }
}
