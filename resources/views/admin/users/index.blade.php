<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestion des utilisateurs</h2>
            <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">+ Nouvel utilisateur</a>
        </div>
    </x-slot>

    @php $roles = ['admin' => 'Administrateur', 'enseignant' => 'Enseignant', 'etudiant' => 'Étudiant']; @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="GET" class="flex flex-col md:flex-row gap-3 mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom ou e-mail..."
                   class="flex-1 border-gray-300 rounded-md shadow-sm">
            <select name="role" class="border-gray-300 rounded-md shadow-sm">
                <option value="">Tous les rôles</option>
                @foreach ($roles as $valeur => $label)
                    <option value="{{ $valeur }}" @selected(request('role') === $valeur)>{{ $label }}</option>
                @endforeach
            </select>
            <x-primary-button class="justify-center">Filtrer</x-primary-button>
        </form>

        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Nom</th><th class="px-4 py-3">E-mail</th><th class="px-4 py-3">Rôle</th>
                        <th class="px-4 py-3">Statut</th><th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $u->name }}</td>
                            <td class="px-4 py-3">{{ $u->email }}</td>
                            <td class="px-4 py-3">{{ $roles[$u->role] ?? $u->role }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded-full {{ $u->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $u->is_active ? 'Actif' : 'Désactivé' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $u) }}" class="text-indigo-600 hover:underline">Modifier</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                                          onsubmit="return confirm('Supprimer définitivement {{ $u->name }} ?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-app-layout>
