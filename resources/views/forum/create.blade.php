<x-app-layout>
    <x-slot name="header">
        <p class="text-sm text-gray-500">{{ $course->title }}</p>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle discussion</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('forum.store', $course) }}" class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            <div>
                <x-input-label for="title" value="Sujet *" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required />
            </div>
            <div>
                <x-input-label for="body" value="Message *" />
                <textarea id="body" name="body" rows="6" required
                          class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('body') }}</textarea>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('forum.index', $course) }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>Publier</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
