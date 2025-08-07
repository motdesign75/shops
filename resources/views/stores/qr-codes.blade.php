@extends('layouts.app')

@section('title', 'QR-Codes der Stores')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">
        <h1 class="text-2xl font-bold text-gray-800">🏪 QR-Codes aller teilnehmenden Stores</h1>

        <table class="min-w-full table-auto border-collapse border border-gray-200 shadow-sm bg-white rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">Store</th>
                    <th class="border px-4 py-2">QR-Code</th>
                    <th class="border px-4 py-2">Scan-Link</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stores as $store)
                    <tr>
                        <td class="border px-4 py-2">{{ $store->name }}</td>
                        <td class="border px-4 py-2 text-center">
                            {!! QrCode::size(100)->generate(route('store.redeem.qr', $store->code)) !!}
                        </td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('store.redeem.qr', $store->code) }}" target="_blank" class="text-blue-600 underline">
                                {{ route('store.redeem.qr', $store->code) }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
