<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes cours</h2>
            <a href="{{ route('teacher.courses.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">+ Nouveau cours</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Titre</th>
                        <th class="px-4 py-3">Catégorie</th>
                        <th class="px-4 py-3">Chapitres</th>
                        <th class="px-4 py-3">Étudiants</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $course->title }}</td>
                            <td class="px-4 py-3">{{ $course->category->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $course->lessons_count }}</td>
                            <td class="px-4 py-3">{{ $course->students_count }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded-full {{ $course->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_published ? 'Publié' : 'Brouillon' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('teacher.courses.show', $course) }}" class="text-indigo-600 hover:underline">Gérer</a>
                                <a href="{{ route('teacher.courses.edit', $course) }}" class="text-gray-600 hover:underline">Modifier</a>
                                <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Supprimer ce cours et tout son contenu ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun cours. Cliquez sur « Nouveau cours » pour commencer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
