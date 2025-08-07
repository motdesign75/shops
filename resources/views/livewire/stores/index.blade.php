<div class="max-w-2xl mx-auto p-6 space-y-6">

    <h1 class="text-2xl font-bold text-gray-800">🏪 Store-Verwaltung</h1>

    @if (session()->has('success'))
        <div class="p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label for="name" class="block font-medium">Name</label>
            <input type="text" id="name" wire:model.defer="name"
                class="w-full border rounded p-2" placeholder="z. B. Rewe Sarstedt">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="location" class="block font-medium">Ort (optional)</label>
            <input type="text" id="location" wire:model.defer="location"
                class="w-full border rounded p-2" placeholder="z. B. Hildesheimer Straße 10">
            @error('location') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            ➕ Store anlegen
        </button>
    </form>

    <hr class="my-6">

    <h2 class="text-xl font-semibold text-gray-700">Bestehende Stores</h2>

    <ul class="space-y-2">
        @forelse($stores as $store)
            <li class="p-3 border rounded shadow-sm">
                <strong>{{ $store->name }}</strong><br>
                <span class="text-gray-500 text-sm">{{ $store->location }}</span>
            </li>
        @empty
            <li class="text-gray-500">Noch keine Stores vorhanden.</li>
        @endforelse
    </ul>
</div>
