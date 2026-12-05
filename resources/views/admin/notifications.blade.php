<x-layout title="Notifications">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Notifications</h1>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        @forelse($notifications as $notification)
            <div @class([
                'p-4 border-b border-gray-100 flex justify-between items-start',
                'bg-orange-50' => $notification->unread(),
            ])>
                <div>
                    <p class="text-sm text-gray-800">{{ $notification->data['message'] ?? 'Notification' }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @if($notification->unread())
                    <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="text-xs text-orange-600 hover:text-orange-800">Marquer lue</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="p-8 text-center text-gray-500">Aucune notification.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $notifications->links() }}</div>
</x-layout>