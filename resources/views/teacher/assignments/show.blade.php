<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <a href="{{ route('teacher.courses.show', $assignment->course) }}" class="text-sm text-indigo-600 hover:underline">← {{ $assignment->course->title }}</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $assignment->title }}</h2>
                <p class="text-sm {{ $assignment->isOpen() ? 'text-gray-500' : 'text-red-600' }}">
                    Date limite : {{ $assignment->due_date->format('d/m/Y à H:i') }} {{ $assignment->isOpen() ? '' : '(dépassée)' }} · noté sur {{ $assignment->max_score }}
                </p>
            </div>
            <form method="POST" action="{{ route('teacher.assignments.destroy', $assignment) }}" onsubmit="return confirm('Supprimer ce devoir et tous les rendus ?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 border border-red-200 px-4 py-2 rounded-md hover:bg-red-50">Supprimer le devoir</button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-2">Consigne</h3>
            <p class="text-gray-700 whitespace-pre-line">{{ $assignment->instructions }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">
                Rendus : {{ $assignment->submissions->count() }} / {{ $assignment->course->students->count() }} étudiant(s)
            </h3>

            @forelse ($assignment->submissions as $rendu)
                <form method="POST" action="{{ route('teacher.submissions.grade', $rendu) }}"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center py-3 border-b last:border-0">
                    @csrf @method('PUT')
                    <div class="md:col-span-3">
                        <div class="font-medium text-gray-800">{{ $rendu->user->name }}</div>
                        <div class="text-xs text-gray-400">Déposé le {{ $rendu->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <a href="{{ asset('storage/'.$rendu->file_path) }}" target="_blank" class="text-sm text-indigo-600 hover:underline">Télécharger ↓</a>
                    </div>
                    <div class="md:col-span-2 flex items-center gap-1">
                        <input name="grade" type="number" step="0.25" min="0" max="{{ $assignment->max_score }}" value="{{ $rendu->grade }}" required
                               class="w-20 border-gray-300 rounded-md text-sm"> <span class="text-sm text-gray-500">/ {{ $assignment->max_score }}</span>
                    </div>
                    <div class="md:col-span-4">
                        <input name="feedback" value="{{ $rendu->feedback }}" placeholder="Commentaire pour l'étudiant"
                               class="w-full border-gray-300 rounded-md text-sm">
                    </div>
                    <div class="md:col-span-1">
                        <x-primary-button class="w-full justify-center">{{ $rendu->grade === null ? 'Noter' : 'Modifier' }}</x-primary-button>
                    </div>
                </form>
            @empty
                <p class="text-sm text-gray-500">Aucun rendu pour l'instant.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
