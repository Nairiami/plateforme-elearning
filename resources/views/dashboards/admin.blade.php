<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tableau de bord – Administrateur</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Statistiques globales (BF23) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ([
                ['Étudiants', $nbEtudiants],
                ['Enseignants', $nbEnseignants],
                ['Cours', $nbCours],
                ['Inscriptions', $nbInscriptions],
            ] as [$label, $valeur])
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                    <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $valeur }}</div>
                </div>
            @endforeach
        </div>

        <!-- Derniers inscrits -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Derniers utilisateurs inscrits</h3>
            <table class="w-full text-sm">
                <thead class="text-left text-gray-500 border-b">
                    <tr><th class="py-2">Nom</th><th>E-mail</th><th>Rôle</th><th>Inscrit le</th></tr>
                </thead>
                <tbody>
                    @foreach ($derniersUtilisateurs as $u)
                        <tr class="border-b last:border-0">
                            <td class="py-2">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ ['admin' => 'Administrateur', 'enseignant' => 'Enseignant', 'etudiant' => 'Étudiant'][$u->role] ?? $u->role }}</td>
                            <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex flex-wrap gap-3 mt-6">
                <a href="{{ route('admin.users.index') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-700">Gérer les utilisateurs</a>
                <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 text-sm px-4 py-2 rounded-md hover:bg-gray-50">Gérer les catégories</a>
                <a href="{{ route('admin.courses.index') }}" class="border border-gray-300 text-sm px-4 py-2 rounded-md hover:bg-gray-50">Modérer les cours</a>
            </div>
        </div>
    </div>
</x-app-layout>
