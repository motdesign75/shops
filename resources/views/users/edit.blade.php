@extends('layouts.app')

@section('title', 'Benutzer bearbeiten')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">👤 Benutzer bearbeiten</h1>

    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">E-Mail</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="store_id" class="block text-sm font-medium text-gray-700">Zugeordneter Store</label>
            <select name="store_id" id="store_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">— Kein Store —</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}" @selected(old('store_id', $user->store_id) == $store->id)>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>
            @error('store_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">💾 Speichern</button>
        </div>
    </form>
</div>
@endsection
