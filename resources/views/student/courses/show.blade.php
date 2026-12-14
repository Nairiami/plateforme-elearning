<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $course->title }}</h2>
        <p class="text-sm text-gray-500">Enseignant : {{ $course->teacher->name }}</p>
        <div class="mt-3 max-w-md">
            <div class="flex justify-between text-xs text-gray-500"><span>Ma progression</span><span>{{ $progression }} %</span></div>
            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $progression }}%"></div>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Annonces -->
            @if ($course->announcements->isNotEmpty())
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5">
                    <h3 class="font-semibold text-yellow-800 mb-2">Annonces</h3>
                    @foreach ($course->announcements->take(3) as $annonce)
                        <div class="py-2 border-b border-yellow-100 last:border-0 text-sm">
                            <span class="font-medium text-gray-800">{{ $annonce->title }}</span>
                            <span class="text-xs text-gray-400">· {{ $annonce->created_at->format('d/m/Y') }}</span>
                            <p class="text-gray-700">{{ $annonce->content }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Chapitres -->
            <div class="bg-white rounded-lg shadow-sm divide-y">
                <h3 class="font-semibold text-gray-800 p-4">Chapitres</h3>
                @forelse ($course->lessons as $lesson)
                    <a href="{{ route('student.lessons.show', [$course, $lesson]) }}" class="flex items-center justify-between p-4 hover:bg-gray-50">
                        <div class="flex items-center gap-3">
                            @if (in_array($lesson->id, $termines))
                                <span class="w-7 h-7 rounded-full bg-green-500 text-white flex items-center justify-center text-sm">✓</span>
                            @else
                                <span class="w-7 h-7 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-xs">{{ $loop->iteration }}</span>
                            @endif
                            <span class="text-gray-800">{{ $lesson->title }}</span>
                        </div>
                        <span class="text-sm text-indigo-600">{{ in_array($lesson->id, $termines) ? 'Revoir' : 'Commencer' }} →</span>
                    </a>
                @empty
                    <p class="p-6 text-gray-500 text-sm">Ce cours ne contient pas encore de chapitres.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <!-- Quiz -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="font-semibold text-gray-800 mb-3">Quiz</h3>
                @forelse ($course->quizzes as $quiz)
                    <a href="{{ route('student.quizzes.show', [$course, $quiz]) }}" class="flex justify-between py-2 border-b last:border-0 text-sm hover:text-indigo-600">
                        <span>{{ $quiz->title }}</span>
                        @if (isset($mesQuiz[$quiz->id]))
                            <span class="font-semibold text-green-700">{{ $mesQuiz[$quiz->id] }} / 20</span>
                        @else
                            <span class="text-indigo-600">Passer →</span>
                        @endif
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Aucun quiz.</p>
                @endforelse
            </div>

            <!-- Devoirs -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="font-semibold text-gray-800 mb-3">Devoirs</h3>
                @forelse ($course->assignments as $devoir)
                    @php $rendu = $mesRendus[$devoir->id] ?? null; @endphp
                    <a href="{{ route('student.assignments.show', [$course, $devoir]) }}" class="block py-2 border-b last:border-0 text-sm hover:text-indigo-600">
                        <div class="flex justify-between">
                            <span>{{ $devoir->title }}</span>
                            @if ($rendu && $rendu->grade !== null)
                                <span class="font-semibold text-green-700">{{ $rendu->grade }} / {{ $devoir->max_score }}</span>
                            @elseif ($rendu)
                                <span class="text-gray-500">Rendu</span>
                            @else
                                <span class="{{ $devoir->isOpen() ? 'text-orange-500' : 'text-red-600' }}">{{ $devoir->isOpen() ? 'À rendre' : 'Fermé' }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-400">Limite : {{ $devoir->due_date->format('d/m/Y H:i') }}</div>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Aucun devoir.</p>
                @endforelse
            </div>

            <a href="{{ route('forum.index', $course) }}" class="block text-center bg-white rounded-lg shadow-sm p-4 text-indigo-600 font-medium hover:bg-indigo-50">Forum du cours : poser une question →</a>
        </div>
    </div>
</x-app-layout>
