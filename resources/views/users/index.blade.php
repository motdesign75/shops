@extends('layouts.app')

@section('title', 'Benutzerverwaltung')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">👤 Benutzerverwaltung</h1>

    @if (session('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full table-auto border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left text-sm text-gray-600">
                <th class="p-2">Name</th>
                <th class="p-2">E-Mail</th>
                <th class="p-2">Store</th>
                <th class="p-2">Aktion</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @foreach ($users as $user)
                <tr class="border-b">
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                    <td class="p-2">{{ $user->store?->name ?? '—' }}</td>
                    <td class="p-2">
                        <a href="{{ route('users.edit', $user) }}"
                           class="text-blue-600 hover:underline">Bearbeiten</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
