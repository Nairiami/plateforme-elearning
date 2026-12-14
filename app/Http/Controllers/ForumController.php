<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Discussion;
use App\Models\Reply;
use App\Notifications\PlatformNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Forum d'un cours (CU15) et modération (CU7).
 * Accès : enseignant du cours, étudiants inscrits, administrateur.
 */
class ForumController extends Controller
{
    private function authorizeAccess(Request $request, Course $course): void
    {
        abort_unless($course->canBeAccessedBy($request->user()), 403, 'Vous n\'avez pas accès au forum de ce cours.');
    }

    public function index(Request $request, Course $course): View
    {
        $this->authorizeAccess($request, $course);

        $peutModerer = $course->canBeModeratedBy($request->user());

        $discussions = $course->discussions()
            ->with('user')
            ->withCount('replies')
            ->when(! $peutModerer, fn ($q) => $q->where('is_hidden', false))
            ->paginate(15);

        return view('forum.index', compact('course', 'discussions', 'peutModerer'));
    }

    public function create(Request $request, Course $course): View
    {
        $this->authorizeAccess($request, $course);

        return view('forum.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeAccess($request, $course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ], [], ['title' => 'titre', 'body' => 'message']);

        $discussion = $course->discussions()->create($data + ['user_id' => $request->user()->id]);

        if (! $course->isTaughtBy($request->user())) {
            $course->teacher->notify(new PlatformNotification(
                "Nouvelle question dans le forum de « {$course->title} » : {$discussion->title}",
                route('forum.show', $discussion)
            ));
        }

        return redirect()->route('forum.show', $discussion)->with('success', 'Discussion publiée.');
    }

    public function show(Request $request, Discussion $discussion): View
    {
        $course = $discussion->course;
        $this->authorizeAccess($request, $course);

        $peutModerer = $course->canBeModeratedBy($request->user());
        abort_if($discussion->is_hidden && ! $peutModerer, 404);

        $discussion->load(['user', 'replies.user']);

        return view('forum.show', compact('course', 'discussion', 'peutModerer'));
    }

    public function reply(Request $request, Discussion $discussion): RedirectResponse
    {
        $course = $discussion->course;
        $this->authorizeAccess($request, $course);

        $data = $request->validate(['body' => ['required', 'string']], [], ['body' => 'réponse']);

        $discussion->replies()->create($data + ['user_id' => $request->user()->id]);

        // Notifier l'auteur de la discussion et l'enseignant (sauf soi-même)
        $destinataires = collect([$discussion->user, $course->teacher])
            ->unique('id')
            ->reject(fn ($u) => $u->id === $request->user()->id);

        foreach ($destinataires as $destinataire) {
            $destinataire->notify(new PlatformNotification(
                "{$request->user()->name} a répondu à « {$discussion->title} »",
                route('forum.show', $discussion)
            ));
        }

        return back()->with('success', 'Réponse publiée.');
    }

    /** Masquer / réafficher une discussion (modération) */
    public function toggleDiscussion(Request $request, Discussion $discussion): RedirectResponse
    {
        abort_unless($discussion->course->canBeModeratedBy($request->user()), 403);

        $discussion->update(['is_hidden' => ! $discussion->is_hidden]);

        return back()->with('success', $discussion->is_hidden ? 'Discussion masquée.' : 'Discussion réaffichée.');
    }

    /** Masquer / réafficher une réponse (modération) */
    public function toggleReply(Request $request, Reply $reply): RedirectResponse
    {
        abort_unless($reply->discussion->course->canBeModeratedBy($request->user()), 403);

        $reply->update(['is_hidden' => ! $reply->is_hidden]);

        return back()->with('success', $reply->is_hidden ? 'Réponse masquée.' : 'Réponse réaffichée.');
    }
}
