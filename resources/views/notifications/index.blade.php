<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Notifications</h2>
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button class="text-sm text-indigo-600 hover:underline">Tout marquer comme lu</button>
            </form>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm divide-y">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.open', $notification->id) }}"
                   class="flex items-start gap-3 p-4 hover:bg-gray-50 {{ $notification->read_at ? '' : 'bg-indigo-50' }}">
                    <span class="mt-1.5 w-2 h-2 rounded-full {{ $notification->read_at ? 'bg-transparent' : 'bg-indigo-600' }}"></span>
                    <div>
                        <p class="text-sm text-gray-800 {{ $notification->read_at ? '' : 'font-medium' }}">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @empty
                <p class="p-6 text-gray-500 text-sm">Aucune notification.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $notifications->links() }}</div>
    </div>
</x-app-layout>
