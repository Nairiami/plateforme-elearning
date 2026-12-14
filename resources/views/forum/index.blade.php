<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <p class="text-sm text-gray-500">{{ $course->title }}</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Forum du cours</h2>
            </div>
            <a href="{{ route('forum.create', $course) }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">+ Nouvelle discussion</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm divide-y">
            @forelse ($discussions as $discussion)
                <a href="{{ route('forum.show', $discussion) }}" class="block p-4 hover:bg-gray-50 {{ $discussion->is_hidden ? 'opacity-50' : '' }}">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-800">
                            {{ $discussion->title }}
                            @if ($discussion->is_hidden) <span class="text-xs text-red-500">(masquée)</span> @endif
                        </span>
                        <span class="text-xs text-gray-500">{{ $discussion->replies_count }} réponse(s)</span>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">Par {{ $discussion->user->name }} · {{ $discussion->created_at->diffForHumans() }}</div>
                </a>
            @empty
                <p class="p-6 text-gray-500 text-sm">Aucune discussion pour l'instant. Posez la première question !</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $discussions->links() }}</div>
    </div>
</x-app-layout>
