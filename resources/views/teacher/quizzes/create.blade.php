<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $course->title }} – Nouveau quiz</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('teacher.quizzes.store', $course) }}" class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            <div>
                <x-input-label for="title" value="Titre du quiz *" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required />
            </div>
            <div>
                <x-input-label for="duration" value="Durée indicative (minutes)" />
                <x-text-input id="duration" name="duration" type="number" min="1" class="block mt-1 w-40" :value="old('duration', 10)" />
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('teacher.courses.show', $course) }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>Créer et ajouter les questions</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
