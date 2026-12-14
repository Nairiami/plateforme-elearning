<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $user->exists ? 'Modifier '.$user->name : 'Nouvel utilisateur' }}</h2>
    </x-slot>

    @php $estMoi = $user->exists && $user->id === auth()->id(); @endphp

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
              class="bg-white rounded-lg shadow-sm p-6 space-y-5">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div>
                <x-input-label for="name" value="Nom complet *" />
                <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $user->name)" required />
            </div>
            <div>
                <x-input-label for="email" value="E-mail *" />
                <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $user->email)" required />
            </div>
            <div>
                <x-input-label for="role" value="Rôle *" />
                <select id="role" name="role" @disabled($estMoi) class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                    @foreach (['etudiant' => 'Étudiant', 'enseignant' => 'Enseignant', 'admin' => 'Administrateur'] as $valeur => $label)
                        <option value="{{ $valeur }}" @selected(old('role', $user->role) === $valeur)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($estMoi)
                    <input type="hidden" name="role" value="admin">
                    <p class="text-xs text-gray-400 mt-1">Vous ne pouvez pas modifier votre propre rôle.</p>
                @endif
            </div>
            <div>
                <x-input-label for="password" :value="$user->exists ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe *'" />
                <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" :required="! $user->exists" autocomplete="new-password" />
            </div>
            @unless ($estMoi)
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600"
                           @checked(old('is_active', $user->is_active ?? true))>
                    <span class="text-sm text-gray-700">Compte actif (décocher pour bloquer la connexion)</span>
                </label>
            @endunless

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm text-gray-600">Annuler</a>
                <x-primary-button>{{ $user->exists ? 'Enregistrer' : 'Créer' }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
