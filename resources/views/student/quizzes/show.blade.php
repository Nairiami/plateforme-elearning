<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('student.courses.show', $course) }}" class="text-sm text-indigo-600 hover:underline">← {{ $course->title }}</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $quiz->title }}</h2>
        <p class="text-sm text-gray-500">{{ $quiz->questions->count() }} question(s){{ $quiz->duration ? ' · durée conseillée : '.$quiz->duration.' min' : '' }}</p>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-4">
        @if ($tentative)
            <!-- Résultat et corrigé -->
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <p class="text-gray-500">Votre note</p>
                <p class="text-4xl font-bold {{ $tentative->score >= 10 ? 'text-green-600' : 'text-red-600' }}">{{ $tentative->score }} / 20</p>
                <p class="text-xs text-gray-400 mt-1">Passé le {{ $tentative->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            @php $reponses = session('reponses', []); @endphp
            @foreach ($quiz->questions as $question)
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="font-medium text-gray-800">{{ $loop->iteration }}. {{ $question->statement }}</p>
                    <ul class="mt-2 space-y-1 text-sm">
                        @foreach ($question->choices as $choix)
                            @php $choisi = isset($reponses[$question->id]) && (int) $reponses[$question->id] === $choix->id; @endphp
                            <li class="px-3 py-1 rounded
                                {{ $choix->is_correct ? 'bg-green-50 text-green-800 font-medium' : ($choisi ? 'bg-red-50 text-red-700' : 'text-gray-600') }}">
                                {{ $choix->is_correct ? '✓' : ($choisi ? '✗' : '○') }} {{ $choix->text }}
                                @if ($choisi) <span class="text-xs">(votre réponse)</span> @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @elseif ($quiz->questions->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-6 text-gray-500">Ce quiz ne contient pas encore de questions.</div>
        @else
            <!-- Formulaire du quiz -->
            <form method="POST" action="{{ route('student.quizzes.submit', [$course, $quiz]) }}" class="space-y-4"
                  onsubmit="return confirm('Valider vos réponses ? Vous ne pourrez passer ce quiz qu\'une seule fois.')">
                @csrf
                @foreach ($quiz->questions as $question)
                    <div class="bg-white rounded-lg shadow-sm p-5">
                        <p class="font-medium text-gray-800">{{ $loop->iteration }}. {{ $question->statement }}
                            <span class="text-xs text-gray-400">({{ $question->points }} pt)</span></p>
                        <div class="mt-3 space-y-2">
                            @foreach ($question->choices as $choix)
                                <label class="flex items-center gap-3 px-3 py-2 border rounded-md hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choix->id }}" class="text-indigo-600">
                                    <span class="text-sm text-gray-700">{{ $choix->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-end">
                    <x-primary-button>Valider mes réponses</x-primary-button>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>
