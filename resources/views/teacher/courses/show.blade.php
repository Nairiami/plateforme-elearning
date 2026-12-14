{{-- Page de gestion d'un cours par l'enseignant --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $course->title }}</h2>
                <p class="text-sm text-gray-500">
                    {{ $course->category->name ?? 'Sans catégorie' }} ·
                    {{ $course->is_published ? 'Publié' : 'Brouillon (non visible par les étudiants)' }}
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('teacher.courses.edit', $course) }}" class="text-sm border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50">Modifier le cours</a>
                <a href="{{ route('teacher.lessons.create', $course) }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">+ Ajouter un chapitre</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chapitres et ressources -->
        <div class="lg:col-span-2 space-y-4">
            <h3 class="font-semibold text-gray-800">Chapitres ({{ $course->lessons->count() }})</h3>

            @forelse ($course->lessons as $lesson)
                <div class="bg-white rounded-lg shadow-sm p-5" x-data="{ ajout: false }">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-xs text-gray-400">Chapitre {{ $lesson->position }}</div>
                            <div class="font-medium text-gray-800">{{ $lesson->title }}</div>
                        </div>
                        <div class="flex gap-3 text-sm">
                            <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="text-gray-600 hover:underline">Modifier</a>
                            <form action="{{ route('teacher.lessons.destroy', $lesson) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce chapitre ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </div>

                    <!-- Ressources du chapitre -->
                    <ul class="mt-3 space-y-1 text-sm">
                        @foreach ($lesson->resources as $res)
                            <li class="flex justify-between items-center bg-gray-50 rounded px-3 py-2">
                                <span>
                                    <span class="text-xs uppercase font-semibold text-indigo-600 me-2">{{ $res->type }}</span>
                                    <a href="{{ $res->url }}" target="_blank" class="hover:underline">{{ $res->title }}</a>
                                </span>
                                <form action="{{ route('teacher.resources.destroy', $res) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette ressource ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 text-xs hover:underline">Retirer</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>

                    <button @click="ajout = !ajout" class="mt-3 text-sm text-indigo-600 hover:underline">+ Ajouter une ressource</button>

                    <!-- Formulaire d'ajout de ressource -->
                    <form x-show="ajout" style="display: none" x-data="{ type: 'pdf' }" method="POST" enctype="multipart/form-data"
                          action="{{ route('teacher.resources.store', $lesson) }}"
                          class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3 items-end border-t pt-3">
                        @csrf
                        <div class="md:col-span-1">
                            <label class="text-xs text-gray-500">Type</label>
                            <select name="type" x-model="type" class="w-full border-gray-300 rounded-md text-sm">
                                <option value="pdf">PDF</option>
                                <option value="video">Vidéo (mp4)</option>
                                <option value="lien">Lien web</option>
                            </select>
                        </div>
                        <div class="md:col-span-1">
                            <label class="text-xs text-gray-500">Titre</label>
                            <input name="title" required class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div class="md:col-span-1">
                            <label class="text-xs text-gray-500" x-text="type === 'lien' ? 'Adresse (URL)' : 'Fichier (20 Mo max)'"></label>
                            <input x-show="type !== 'lien'" type="file" name="file" class="w-full text-sm">
                            <input x-show="type === 'lien'" type="url" name="url" placeholder="https://..." class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                        <div class="md:col-span-1">
                            <x-primary-button class="w-full justify-center">Ajouter</x-primary-button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-gray-500 text-sm">
                    Aucun chapitre pour l'instant. Cliquez sur « Ajouter un chapitre ».
                </div>
            @endforelse
        </div>

        <!-- Colonne de droite : quiz, devoirs, annonces, forum, étudiants -->
        <div class="space-y-6">
            <!-- Quiz (CU11) -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-800">Quiz</h3>
                    <a href="{{ route('teacher.quizzes.create', $course) }}" class="text-sm text-indigo-600 hover:underline">+ Nouveau</a>
                </div>
                @forelse ($course->quizzes as $quiz)
                    <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="block py-2 border-b last:border-0 text-sm hover:text-indigo-600">
                        {{ $quiz->title }}
                        <span class="text-xs text-gray-400">· {{ $quiz->questions_count }} question(s) · {{ $quiz->attempts_count }} tentative(s)</span>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Aucun quiz.</p>
                @endforelse
            </div>

            <!-- Devoirs (CU12) -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-800">Devoirs</h3>
                    <a href="{{ route('teacher.assignments.create', $course) }}" class="text-sm text-indigo-600 hover:underline">+ Nouveau</a>
                </div>
                @forelse ($course->assignments as $devoir)
                    <a href="{{ route('teacher.assignments.show', $devoir) }}" class="block py-2 border-b last:border-0 text-sm hover:text-indigo-600">
                        {{ $devoir->title }}
                        <span class="text-xs text-gray-400">· limite {{ $devoir->due_date->format('d/m/Y H:i') }} · {{ $devoir->submissions_count }} rendu(s)</span>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Aucun devoir.</p>
                @endforelse
            </div>

            <!-- Annonces (CU13) -->
            <div class="bg-white rounded-lg shadow-sm p-5" x-data="{ ouvert: false }">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-800">Annonces</h3>
                    <button @click="ouvert = !ouvert" class="text-sm text-indigo-600 hover:underline">+ Publier</button>
                </div>
                <form x-show="ouvert" style="display: none" method="POST" action="{{ route('teacher.announcements.store', $course) }}" class="space-y-2 mb-4">
                    @csrf
                    <input name="title" placeholder="Titre" required class="w-full border-gray-300 rounded-md text-sm">
                    <textarea name="content" rows="3" placeholder="Message aux étudiants" required class="w-full border-gray-300 rounded-md text-sm"></textarea>
                    <x-primary-button>Publier</x-primary-button>
                </form>
                @forelse ($course->announcements as $annonce)
                    <div class="py-2 border-b last:border-0 text-sm">
                        <div class="flex justify-between">
                            <span class="font-medium">{{ $annonce->title }}</span>
                            <form method="POST" action="{{ route('teacher.announcements.destroy', $annonce) }}" onsubmit="return confirm('Supprimer cette annonce ?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </div>
                        <p class="text-gray-600">{{ $annonce->content }}</p>
                        <p class="text-xs text-gray-400">{{ $annonce->created_at->format('d/m/Y') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucune annonce.</p>
                @endforelse
            </div>

            <a href="{{ route('forum.index', $course) }}" class="block text-center bg-white rounded-lg shadow-sm p-4 text-indigo-600 font-medium hover:bg-indigo-50">Ouvrir le forum du cours →</a>

        <!-- Étudiants inscrits (CU14) -->
        <div>
            <h3 class="font-semibold text-gray-800 mb-4">Étudiants inscrits ({{ $course->students->count() }})</h3>
            <div class="bg-white rounded-lg shadow-sm p-5">
                @forelse ($course->students as $etudiant)
                    @php $p = $course->progressFor($etudiant); @endphp
                    <div class="py-2 border-b last:border-0">
                        <div class="flex justify-between text-sm">
                            <span>{{ $etudiant->name }}</span>
                            <span class="text-gray-500">{{ $p }} %</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                            <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $p }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucun étudiant inscrit.</p>
                @endforelse
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
