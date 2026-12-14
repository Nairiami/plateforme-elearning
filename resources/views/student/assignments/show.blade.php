<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('student.courses.show', $course) }}" class="text-sm text-indigo-600 hover:underline">← {{ $course->title }}</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $assignment->title }}</h2>
        <p class="text-sm {{ $assignment->isOpen() ? 'text-gray-500' : 'text-red-600' }}">
            Date limite : {{ $assignment->due_date->format('d/m/Y à H:i') }} {{ $assignment->isOpen() ? '' : '(dépassée)' }} · noté sur {{ $assignment->max_score }}
        </p>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-2">Consigne</h3>
            <p class="text-gray-700 whitespace-pre-line">{{ $assignment->instructions }}</p>
        </div>

        @if ($rendu && $rendu->grade !== null)
            <!-- Devoir corrigé -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <p class="text-sm text-green-800">Devoir corrigé</p>
                <p class="text-3xl font-bold text-green-700">{{ $rendu->grade }} / {{ $assignment->max_score }}</p>
                @if ($rendu->feedback)
                    <p class="mt-3 text-gray-700"><span class="font-medium">Commentaire de l'enseignant :</span> {{ $rendu->feedback }}</p>
                @endif
                <a href="{{ asset('storage/'.$rendu->file_path) }}" target="_blank" class="inline-block mt-3 text-sm text-indigo-600 hover:underline">Voir mon fichier</a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                @if ($rendu)
                    <p class="text-sm text-green-700">✓ Devoir déposé le {{ $rendu->updated_at->format('d/m/Y à H:i') }}.
                        <a href="{{ asset('storage/'.$rendu->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">Voir mon fichier</a></p>
                @endif

                @if ($assignment->isOpen())
                    <form method="POST" enctype="multipart/form-data" action="{{ route('student.assignments.submit', [$course, $assignment]) }}" class="space-y-3">
                        @csrf
                        <x-input-label for="file" :value="$rendu ? 'Remplacer mon fichier' : 'Déposer mon travail'" />
                        <input id="file" type="file" name="file" required class="block w-full text-sm">
                        <p class="text-xs text-gray-400">Formats acceptés : pdf, zip, rar, doc, docx, txt, php, html, css, js, sql · 20 Mo max.</p>
                        <x-primary-button>{{ $rendu ? 'Remplacer' : 'Déposer' }}</x-primary-button>
                    </form>
                @else
                    <p class="text-sm text-red-600">La date limite est dépassée : le dépôt est fermé.</p>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
