{{-- Formulaire commun : ajout et modification d'un chapitre --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $course->title }} – {{ $lesson->exists ? 'Modifier le chapitre' : 'Nouveau chapitre' }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST"
              action="{{ $lesson->exists ? route('teacher.lessons.update', $lesson) : route('teacher.lessons.store', $course) }}"
              class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            @if ($lesson->exists) @method('PUT') @endif

            <div class="grid grid-cols-4 gap-4">
                <div class="col-span-3">
                    <x-input-label for="title" value="Titre du chapitre *" />
                    <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title', $lesson->title)" required />
                </div>
                <div>
                    <x-input-label for="position" value="Ordre *" />
                    <x-text-input id="position" name="position" type="number" min="1" class="block mt-1 w-full" :value="old('position', $lesson->position)" required />
                </div>
            </div>

            <div>
                <x-input-label for="content" value="Contenu du chapitre" />
                <textarea id="content" name="content" rows="12"
                          class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('content', $lesson->content) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Les fichiers (PDF, vidéos) s'ajoutent ensuite depuis la page du cours.</p>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('teacher.courses.show', $course) }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>{{ $lesson->exists ? 'Enregistrer' : 'Ajouter le chapitre' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
