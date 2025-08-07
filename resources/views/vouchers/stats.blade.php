<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Gutschein-Auswertung</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
        }
        h1 {
            margin-bottom: 1rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            padding: 0.75rem;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-muted {
            color: #888;
        }
    </style>
</head>
<body>

    <h1>🎫 Eingelöste Gutscheine</h1>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Einlösedatum</th>
                <th>Geschäft</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vouchers as $voucher)
                <tr>
                    <td>{{ $voucher->code }}</td>
                    <td>{{ $voucher->redeemed_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $voucher->store->name ?? '–' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-muted">Keine eingelösten Gutscheine gefunden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
