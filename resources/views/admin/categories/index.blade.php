<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catégories de cours</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Ajout -->
        <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white rounded-lg shadow-sm p-5 flex flex-col md:flex-row gap-3">
            @csrf
            <input name="name" placeholder="Nom de la catégorie" required class="flex-1 border-gray-300 rounded-md text-sm">
            <input name="description" placeholder="Description (facultatif)" class="flex-1 border-gray-300 rounded-md text-sm">
            <x-primary-button class="justify-center">Ajouter</x-primary-button>
        </form>

        <!-- Liste avec modification en ligne -->
        <div class="bg-white rounded-lg shadow-sm divide-y">
            @forelse ($categories as $categorie)
                <div class="p-4 flex flex-col md:flex-row gap-3 md:items-center" x-data="{ edition: false }">
                    <div class="flex-1" x-show="!edition">
                        <div class="font-medium text-gray-800">{{ $categorie->name }} <span class="text-xs text-gray-400">· {{ $categorie->courses_count }} cours</span></div>
                        <div class="text-sm text-gray-500">{{ $categorie->description }}</div>
                    </div>

                    <form x-show="edition" style="display: none" method="POST" action="{{ route('admin.categories.update', $categorie) }}" class="flex-1 flex flex-col md:flex-row gap-2">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $categorie->name }}" required class="flex-1 border-gray-300 rounded-md text-sm">
                        <input name="description" value="{{ $categorie->description }}" class="flex-1 border-gray-300 rounded-md text-sm">
                        <x-primary-button>OK</x-primary-button>
                    </form>

                    <div class="flex gap-3 text-sm">
                        <button @click="edition = !edition" class="text-indigo-600 hover:underline" x-text="edition ? 'Annuler' : 'Modifier'"></button>
                        <form method="POST" action="{{ route('admin.categories.destroy', $categorie) }}"
                              onsubmit="return confirm('Supprimer cette catégorie ? Ses cours deviendront « sans catégorie ».')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="p-6 text-gray-500 text-sm">Aucune catégorie.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
