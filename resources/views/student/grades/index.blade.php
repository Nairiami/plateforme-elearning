<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes notes et ma progression</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @forelse ($cours as $ligne)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <div>
                        <a href="{{ route('student.courses.show', $ligne['course']) }}" class="font-semibold text-gray-800 hover:text-indigo-600">{{ $ligne['course']->title }}</a>
                        <div class="text-xs text-gray-500">Progression : {{ $ligne['progression'] }} %</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-500">Moyenne</div>
                        <div class="text-2xl font-bold {{ $ligne['moyenne'] === null ? 'text-gray-400' : ($ligne['moyenne'] >= 10 ? 'text-green-600' : 'text-red-600') }}">
                            {{ $ligne['moyenne'] === null ? '—' : $ligne['moyenne'].' / 20' }}
                        </div>
                    </div>
                </div>

                <table class="w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr><th class="py-2">Évaluation</th><th>Type</th><th class="text-right">Note</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($ligne['notes'] as $note)
                            <tr class="border-b last:border-0">
                                <td class="py-2">{{ $note['titre'] }}</td>
                                <td>{{ $note['type'] }}</td>
                                <td class="text-right">{{ $note['note'] === null ? 'Non noté' : $note['note'].' / '.$note['sur'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-2 text-gray-500">Aucune évaluation dans ce cours.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @empty
            <p class="text-gray-500">Vous n'êtes inscrit à aucun cours.</p>
        @endforelse
    </div>
</x-app-layout>
