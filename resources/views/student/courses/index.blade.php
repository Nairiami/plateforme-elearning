<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes cours</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($courses as $course)
            @php $p = $course->progressFor(auth()->user()); @endphp
            <a href="{{ route('student.courses.show', $course) }}" class="bg-white rounded-lg shadow-sm p-5 hover:shadow-md transition">
                <div class="text-xs text-indigo-600 font-semibold uppercase">{{ $course->category->name ?? 'Général' }}</div>
                <h3 class="font-semibold text-gray-800 mt-1">{{ $course->title }}</h3>
                <p class="text-xs text-gray-500 mt-1">{{ $course->teacher->name }}</p>
                <div class="mt-4 flex justify-between text-xs text-gray-500"><span>Progression</span><span>{{ $p }} %</span></div>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $p }}%"></div>
                </div>
            </a>
        @empty
            <p class="text-gray-500">Vous n'êtes inscrit à aucun cours. <a href="{{ route('catalog.index') }}" class="text-indigo-600 underline">Voir le catalogue</a></p>
        @endforelse
    </div>
</x-app-layout>
