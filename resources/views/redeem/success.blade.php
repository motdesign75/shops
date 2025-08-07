@extends('layouts.app')

@section('title', 'Einlösung erfolgreich')

@section('content')
    <div class="max-w-2xl mx-auto text-center mt-12">
        <h1 class="text-3xl font-bold text-green-700 mb-4">✅ Gutschein erfolgreich eingelöst</h1>
        <p class="text-lg text-gray-700 mb-6">
            Vielen Dank! Der Gutschein wurde dem Store <strong>{{ $store->name }}</strong> zugewiesen.
        </p>
        <a href="{{ route('dashboard') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Zurück zum Dashboard
        </a>
    </div>
@endsection
