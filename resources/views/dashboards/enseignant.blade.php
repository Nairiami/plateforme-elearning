<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tableau de bord – Enseignant</h2>
            <a href="{{ route('teacher.courses.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">+ Nouveau cours</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Mes cours</div>
                <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $courses->count() }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Étudiants inscrits</div>
                <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $nbEtudiants }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-sm text-gray-500">Devoirs à corriger</div>
                <div class="text-3xl font-bold text-orange-500 mt-1">{{ $rendusACorriger }}</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Mes cours</h3>
            @forelse ($courses as $course)
                <a href="{{ route('teacher.courses.show', $course) }}" class="flex justify-between items-center py-3 border-b last:border-0 hover:bg-gray-50 px-2 rounded">
                    <div>
                        <div class="font-medium text-gray-800">{{ $course->title }}</div>
                        <div class="text-xs text-gray-500">{{ $course->lessons_count }} chapitre(s) · {{ $course->students_count }} étudiant(s)</div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $course->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $course->is_published ? 'Publié' : 'Brouillon' }}
                    </span>
                </a>
            @empty
                <p class="text-gray-500 text-sm">Vous n'avez pas encore créé de cours.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
