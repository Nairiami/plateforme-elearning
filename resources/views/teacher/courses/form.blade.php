{{-- Formulaire commun : création et modification d'un cours --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $course->exists ? 'Modifier le cours' : 'Nouveau cours' }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $course->exists ? route('teacher.courses.update', $course) : route('teacher.courses.store') }}"
              class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            @if ($course->exists) @method('PUT') @endif

            <div>
                <x-input-label for="title" value="Titre du cours *" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title', $course->title)" required />
            </div>

            <div>
                <x-input-label for="description" value="Description *" />
                <textarea id="description" name="description" rows="5" required
                          class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $course->description) }}</textarea>
            </div>

            <div>
                <x-input-label for="category_id" value="Catégorie" />
                <select id="category_id" name="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">— Aucune —</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" @selected(old('category_id', $course->category_id) == $categorie->id)>{{ $categorie->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="image" value="Image de couverture (facultatif, 2 Mo max)" />
                @if ($course->image)
                    <img src="{{ asset('storage/'.$course->image) }}" alt="" class="h-24 rounded mt-2">
                @endif
                <input id="image" name="image" type="file" accept="image/*" class="block mt-1 w-full text-sm">
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600"
                       @checked(old('is_published', $course->is_published))>
                <span class="text-sm text-gray-700">Publier le cours (visible dans le catalogue)</span>
            </label>

            <div class="flex justify-end gap-3">
                <a href="{{ $course->exists ? route('teacher.courses.show', $course) : route('teacher.courses.index') }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>{{ $course->exists ? 'Enregistrer' : 'Créer le cours' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
