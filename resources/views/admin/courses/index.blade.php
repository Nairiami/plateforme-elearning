<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modération des cours</h2>
        <p class="text-sm text-gray-500">Masquez un cours inapproprié du catalogue, ou ouvrez son forum pour modérer les messages.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Cours</th><th class="px-4 py-3">Enseignant</th><th class="px-4 py-3">Inscrits</th>
                        <th class="px-4 py-3">Discussions</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr class="border-t {{ $course->is_hidden ? 'bg-red-50' : '' }}">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $course->title }}</td>
                            <td class="px-4 py-3">{{ $course->teacher->name }}</td>
                            <td class="px-4 py-3">{{ $course->students_count }}</td>
                            <td class="px-4 py-3">{{ $course->discussions_count }}</td>
                            <td class="px-4 py-3">
                                @if ($course->is_hidden)
                                    <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-700">Masqué</span>
                                @elseif ($course->is_published)
                                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-700">Publié</span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">Brouillon</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('forum.index', $course) }}" class="text-indigo-600 hover:underline">Forum</a>
                                <form method="POST" action="{{ route('admin.courses.toggle', $course) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button class="{{ $course->is_hidden ? 'text-green-700' : 'text-red-600' }} hover:underline">
                                        {{ $course->is_hidden ? 'Réafficher' : 'Masquer' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
