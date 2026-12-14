<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tableau de bord – Étudiant</h2>
            <a href="{{ route('catalog.index') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">Parcourir le catalogue</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Cours suivis</div>
                <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $courses->count() }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Quiz passés</div>
                <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $nbQuiz }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Moyenne aux quiz</div>
                <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $nbQuiz ? $moyenneQuiz.' / 20' : '—' }}</div>
            </div>
        </div>

        <!-- Progression par cours (BF20) -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Ma progression</h3>
            @forelse ($courses as $course)
                @php $p = $course->progressFor(auth()->user()); @endphp
                <a href="{{ route('student.courses.show', $course) }}" class="block py-3 border-b last:border-0 hover:bg-gray-50 px-2 rounded">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-800">{{ $course->title }}</span>
                        <span class="text-gray-500">{{ $p }} %</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $p }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Enseignant : {{ $course->teacher->name }}</div>
                </a>
            @empty
                <p class="text-gray-500 text-sm">Vous n'êtes inscrit à aucun cours. <a href="{{ route('catalog.index') }}" class="text-indigo-600 underline">Voir le catalogue</a></p>
            @endforelse
        </div>
    </div>
</x-app-layout>
