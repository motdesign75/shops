<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'GHG Gutscheinverwaltung' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
    <header class="bg-white shadow px-6 py-4 mb-6">
        <h1 class="text-2xl font-bold text-blue-800">
            {{ $header ?? 'GHG Gutscheinverwaltung' }}
        </h1>
    </header>

    <main class="px-6">
        {{ $slot }}
    </main>
</body>
</html>
