<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $course->title }} – Nouveau devoir</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('teacher.assignments.store', $course) }}" class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            <div>
                <x-input-label for="title" value="Titre du devoir *" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required />
            </div>
            <div>
                <x-input-label for="instructions" value="Consigne *" />
                <textarea id="instructions" name="instructions" rows="6" required
                          class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('instructions') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="due_date" value="Date limite *" />
                    <x-text-input id="due_date" name="due_date" type="datetime-local" class="block mt-1 w-full" :value="old('due_date')" required />
                </div>
                <div>
                    <x-input-label for="max_score" value="Note maximale *" />
                    <x-text-input id="max_score" name="max_score" type="number" min="1" max="100" class="block mt-1 w-full" :value="old('max_score', 20)" required />
                </div>
            </div>
            <p class="text-xs text-gray-400">Les étudiants inscrits recevront une notification.</p>
            <div class="flex justify-end gap-3">
                <a href="{{ route('teacher.courses.show', $course) }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>Publier le devoir</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
