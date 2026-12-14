<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <a href="{{ route('teacher.courses.show', $quiz->course) }}" class="text-sm text-indigo-600 hover:underline">← {{ $quiz->course->title }}</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $quiz->title }}</h2>
                <p class="text-sm text-gray-500">{{ $quiz->questions->count() }} question(s) · {{ $quiz->questions->sum('points') }} point(s) · note ramenée sur 20</p>
            </div>
            <form method="POST" action="{{ route('teacher.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Supprimer ce quiz et ses résultats ?')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 border border-red-200 px-4 py-2 rounded-md hover:bg-red-50">Supprimer le quiz</button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <!-- Questions existantes -->
            @foreach ($quiz->questions as $question)
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <div class="flex justify-between">
                        <p class="font-medium text-gray-800">{{ $loop->iteration }}. {{ $question->statement }} <span class="text-xs text-gray-400">({{ $question->points }} pt)</span></p>
                        <form method="POST" action="{{ route('teacher.questions.destroy', $question) }}" onsubmit="return confirm('Supprimer cette question ?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 hover:underline">Supprimer</button>
                        </form>
                    </div>
                    <ul class="mt-2 space-y-1 text-sm">
                        @foreach ($question->choices as $choix)
                            <li class="{{ $choix->is_correct ? 'text-green-700 font-medium' : 'text-gray-600' }}">
                                {{ $choix->is_correct ? '✓' : '○' }} {{ $choix->text }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <!-- Ajouter une question -->
            <form method="POST" action="{{ route('teacher.questions.store', $quiz) }}" class="bg-white rounded-lg shadow-sm p-5 space-y-4 border-2 border-dashed border-indigo-200">
                @csrf
                <h3 class="font-semibold text-gray-800">Ajouter une question</h3>
                <div class="grid grid-cols-4 gap-3">
                    <div class="col-span-3">
                        <x-input-label for="statement" value="Énoncé *" />
                        <textarea id="statement" name="statement" rows="2" required class="w-full border-gray-300 rounded-md text-sm">{{ old('statement') }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="points" value="Points" />
                        <x-text-input id="points" name="points" type="number" min="1" class="w-full" :value="old('points', 1)" />
                    </div>
                </div>
                <div class="space-y-2">
                    <p class="text-sm text-gray-600">Choix de réponse (cochez la bonne réponse) :</p>
                    @for ($i = 0; $i < 4; $i++)
                        <label class="flex items-center gap-3">
                            <input type="radio" name="correct" value="{{ $i }}" @checked(old('correct', 0) == $i) class="text-indigo-600">
                            <input name="choices[{{ $i }}]" value="{{ old('choices.'.$i) }}" placeholder="Choix {{ $i + 1 }}{{ $i < 2 ? ' *' : ' (facultatif)' }}"
                                   class="flex-1 border-gray-300 rounded-md text-sm">
                        </label>
                    @endfor
                </div>
                <x-primary-button>Ajouter la question</x-primary-button>
            </form>
        </div>

        <!-- Résultats des étudiants -->
        <div>
            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="font-semibold text-gray-800 mb-3">Résultats ({{ $quiz->attempts->count() }})</h3>
                @forelse ($quiz->attempts as $tentative)
                    <div class="flex justify-between py-2 border-b last:border-0 text-sm">
                        <span>{{ $tentative->user->name }}</span>
                        <span class="font-semibold {{ $tentative->score >= 10 ? 'text-green-700' : 'text-red-600' }}">{{ $tentative->score }} / 20</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucun étudiant n'a encore passé ce quiz.</p>
                @endforelse
                @if ($quiz->attempts->isNotEmpty())
                    <p class="text-sm text-gray-600 mt-3">Moyenne : <strong>{{ round($quiz->attempts->avg('score'), 2) }} / 20</strong></p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
