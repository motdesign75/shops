<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neuen Gutschein erstellen</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
        }
        form {
            max-width: 400px;
            margin: auto;
        }
        button {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
        }
    </style>
</head>
<body>
    <h1>Neuen Gutschein erstellen</h1>

    <form method="POST" action="{{ route('vouchers.store') }}">
        @csrf
        <p>Der Code wird automatisch als UUID generiert.</p>
        <button type="submit">🎟 Gutschein erzeugen</button>
    </form>
</body>
</html>
