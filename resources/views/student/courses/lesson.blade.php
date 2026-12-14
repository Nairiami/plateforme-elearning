<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('student.courses.show', $course) }}" class="text-sm text-indigo-600 hover:underline">← {{ $course->title }}</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $lesson->title }}</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Contenu du chapitre -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="text-gray-800 whitespace-pre-line leading-relaxed">{{ $lesson->content ?: 'Pas de texte pour ce chapitre. Consultez les ressources ci-dessous.' }}</div>
        </div>

        <!-- Ressources (BF11) -->
        @if ($lesson->resources->isNotEmpty())
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <h3 class="font-semibold text-gray-800">Ressources</h3>
                @foreach ($lesson->resources as $res)
                    @if ($res->type === 'video')
                        <div>
                            <p class="text-sm text-gray-700 mb-2">{{ $res->title }}</p>
                            <video src="{{ $res->url }}" controls class="w-full rounded"></video>
                        </div>
                    @else
                        <a href="{{ $res->url }}" target="_blank" class="flex items-center gap-3 p-3 border rounded-md hover:bg-gray-50">
                            <span class="text-xs uppercase font-semibold text-indigo-600">{{ $res->type }}</span>
                            <span class="text-gray-800">{{ $res->title }}</span>
                            <span class="ms-auto text-sm text-gray-400">{{ $res->type === 'pdf' ? 'Télécharger' : 'Ouvrir' }} ↗</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <!-- Navigation et progression -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                @if ($precedent)
                    <a href="{{ route('student.lessons.show', [$course, $precedent]) }}" class="text-sm text-gray-600 hover:underline">← Chapitre précédent</a>
                @endif
            </div>

            @if ($estTermine)
                <span class="text-sm text-green-700 bg-green-50 px-4 py-2 rounded-md">✓ Chapitre terminé</span>
            @else
                <form method="POST" action="{{ route('student.lessons.complete', [$course, $lesson]) }}">
                    @csrf
                    <x-primary-button>Marquer comme terminé</x-primary-button>
                </form>
            @endif

            <div>
                @if ($suivant)
                    <a href="{{ route('student.lessons.show', [$course, $suivant]) }}" class="text-sm text-indigo-600 hover:underline">Chapitre suivant →</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
