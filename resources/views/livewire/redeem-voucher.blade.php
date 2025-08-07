<div class="max-w-xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">🎫 Gutschein einlösen</h1>

    <div class="bg-gray-100 p-4 rounded-md text-sm text-gray-700">
        💰 Bereits eingelöst: <strong>{{ number_format($totalRedeemed ?? 0, 2, ',', '.') }} €</strong>
    </div>

    <form wire:submit.prevent="redeem" class="space-y-4">
        <label class="block text-sm font-medium text-gray-700">
            Gutscheincode eingeben oder scannen:
            <input type="text" wire:model.defer="code" autofocus
                   class="mt-1 block w-full rounded border-gray-300 shadow-sm text-lg focus:ring-blue-500 focus:border-blue-500"
                   placeholder="z. B. 98f8a410-c999-4ae3-a5e2-9c405fc5fdd7">
        </label>

        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Einlösen
        </button>
    </form>

    @if(isset($message) && $message)
        <div class="p-4 rounded-md {{ $success ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
            {{ $message }}
        </div>
    @endif
</div>