<x-app-layout>
    <x-slot name="header">
        <div class="text-xs text-indigo-600 font-semibold uppercase">{{ $course->category->name ?? 'Général' }}</div>
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">{{ $course->title }}</h2>
        <p class="text-sm text-gray-500 mt-1">Enseignant : {{ $course->teacher->name }} · {{ $course->students_count }} étudiant(s) inscrit(s)</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-2">Description</h3>
                <p class="text-gray-700 whitespace-pre-line">{{ $course->description }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Programme ({{ $course->lessons->count() }} chapitres)</h3>
                <ol class="space-y-2">
                    @foreach ($course->lessons as $lesson)
                        <li class="flex gap-3 text-sm text-gray-700">
                            <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">{{ $loop->iteration }}</span>
                            {{ $lesson->title }}
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <!-- Inscription au cours -->
        <div>
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-6">
                @guest
                    <p class="text-sm text-gray-600 mb-4">Connectez-vous ou créez un compte étudiant pour suivre ce cours.</p>
                    <a href="{{ route('login') }}" class="block text-center bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Se connecter</a>
                    <a href="{{ route('register') }}" class="block text-center mt-2 border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50">Créer un compte</a>
                @else
                    @if (auth()->user()->isStudent())
                        @if ($estInscrit)
                            <p class="text-sm text-green-700 mb-4">Vous êtes inscrit à ce cours.</p>
                            <a href="{{ route('student.courses.show', $course) }}" class="block text-center bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Accéder au cours</a>
                        @else
                            <form method="POST" action="{{ route('student.enroll', $course) }}">
                                @csrf
                                <x-primary-button class="w-full justify-center">S'inscrire à ce cours</x-primary-button>
                            </form>
                        @endif
                    @else
                        <p class="text-sm text-gray-500">Seuls les comptes étudiants peuvent s'inscrire à un cours.</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</x-app-layout>
