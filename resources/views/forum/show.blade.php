<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('forum.index', $course) }}" class="text-sm text-indigo-600 hover:underline">← Forum : {{ $course->title }}</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $discussion->title }}</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-4">
        <!-- Message initial -->
        <div class="bg-white rounded-lg shadow-sm p-5 {{ $discussion->is_hidden ? 'opacity-60' : '' }}">
            <div class="flex justify-between text-xs text-gray-500 mb-2">
                <span>
                    <strong class="text-gray-800">{{ $discussion->user->name }}</strong>
                    @if ($discussion->user_id === $course->teacher_id) <span class="text-indigo-600">(enseignant)</span> @endif
                    · {{ $discussion->created_at->format('d/m/Y H:i') }}
                </span>
                @if ($peutModerer)
                    <form method="POST" action="{{ route('forum.toggle', $discussion) }}">
                        @csrf @method('PATCH')
                        <button class="text-red-500 hover:underline">{{ $discussion->is_hidden ? 'Réafficher' : 'Masquer' }}</button>
                    </form>
                @endif
            </div>
            <p class="text-gray-800 whitespace-pre-line">{{ $discussion->body }}</p>
        </div>

        <!-- Réponses -->
        @foreach ($discussion->replies as $reponse)
            @continue($reponse->is_hidden && ! $peutModerer)
            <div class="ms-8 rounded-lg p-4 {{ $reponse->user_id === $course->teacher_id ? 'bg-indigo-50 border border-indigo-100' : 'bg-white shadow-sm' }} {{ $reponse->is_hidden ? 'opacity-50' : '' }}">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>
                        <strong class="text-gray-800">{{ $reponse->user->name }}</strong>
                        @if ($reponse->user_id === $course->teacher_id) <span class="text-indigo-600">(enseignant)</span> @endif
                        · {{ $reponse->created_at->format('d/m/Y H:i') }}
                        @if ($reponse->is_hidden) <span class="text-red-500">(masquée)</span> @endif
                    </span>
                    @if ($peutModerer)
                        <form method="POST" action="{{ route('forum.reply.toggle', $reponse) }}">
                            @csrf @method('PATCH')
                            <button class="text-red-500 hover:underline">{{ $reponse->is_hidden ? 'Réafficher' : 'Masquer' }}</button>
                        </form>
                    @endif
                </div>
                <p class="text-gray-800 whitespace-pre-line text-sm">{{ $reponse->body }}</p>
            </div>
        @endforeach

        <!-- Répondre -->
        <form method="POST" action="{{ route('forum.reply', $discussion) }}" class="ms-8 bg-white rounded-lg shadow-sm p-4 space-y-3">
            @csrf
            <textarea name="body" rows="3" required placeholder="Votre réponse..."
                      class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('body') }}</textarea>
            <x-primary-button>Répondre</x-primary-button>
        </form>
    </div>
</x-app-layout>
