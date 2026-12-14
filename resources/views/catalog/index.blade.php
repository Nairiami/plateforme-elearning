<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catalogue des cours</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Recherche et filtre (BF10) -->
        <form method="GET" class="flex flex-col md:flex-row gap-3 mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un cours..."
                   class="flex-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select name="categorie" class="border-gray-300 rounded-md shadow-sm">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(request('categorie') == $categorie->id)>{{ $categorie->name }}</option>
                @endforeach
            </select>
            <x-primary-button class="justify-center">Rechercher</x-primary-button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($courses as $course)
                <a href="{{ route('catalog.show', $course) }}" class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                    @if ($course->image)
                        <img src="{{ asset('storage/'.$course->image) }}" alt="" class="h-40 w-full object-cover">
                    @else
                        <div class="h-40 bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-4xl font-bold">
                            {{ mb_substr($course->title, 0, 1) }}
                        </div>
                    @endif
                    <div class="p-5">
                        <div class="text-xs text-indigo-600 font-semibold uppercase">{{ $course->category->name ?? 'Général' }}</div>
                        <h3 class="font-semibold text-gray-800 mt-1">{{ $course->title }}</h3>
                        <p class="text-sm text-gray-500 mt-2">{{ \Illuminate\Support\Str::limit($course->description, 100) }}</p>
                        <div class="text-xs text-gray-400 mt-4">
                            {{ $course->teacher->name }} · {{ $course->lessons_count }} chapitre(s) · {{ $course->students_count }} inscrit(s)
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-gray-500">Aucun cours ne correspond à votre recherche.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
