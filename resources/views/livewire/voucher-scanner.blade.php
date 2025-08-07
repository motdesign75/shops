<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow space-y-4">
    <h2 class="text-2xl font-bold text-gray-800">🎫 Gutschein einlösen</h2>

    @if ($message)
        <div class="p-4 rounded 
            @if($status === 'success') bg-green-100 text-green-800
            @elseif($status === 'warning') bg-yellow-100 text-yellow-800
            @else bg-red-100 text-red-800 @endif">
            {{ $message }}
        </div>
    @endif

    <form wire:submit.prevent="redeem" class="space-y-4">
        <input type="text" wire:model="code" placeholder="Gutscheincode eingeben"
               class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Einlösen
        </button>
    </form>
</div>
