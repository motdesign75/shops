<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – Gutscheinsystem</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
            background: #f9f9f9;
        }
        h1 {
            margin-bottom: 1rem;
        }
        .nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .nav a {
            background: #2954A3;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        .card {
            background: white;
            border: 1px solid #ddd;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .code {
            font-size: 0.75rem;
            word-break: break-word;
            margin-top: 0.5rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            background: white;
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
        .section {
            margin-top: 3rem;
        }
        .print-button {
            margin-top: 0.5rem;
            display: inline-block;
            background: #444;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <h1>🎛 Gutscheinsystem-Dashboard</h1>

    {{-- Erfolgsmeldung --}}
    @if(session('success'))
        <div style="background: #d4edda; padding: 1rem; border-left: 4px solid #28a745; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Navigation --}}
    <div class="nav">
        <a href="{{ route('vouchers.index') }}">🎫 Gutscheine verwalten</a>
        <a href="{{ route('vouchers.create') }}">➕ Gutschein erstellen</a>
        <a href="{{ route('stores.index') }}">🏪 Stores verwalten</a>
        <a href="{{ route('stores.qrcodes') }}">📎 Store-QR-Codes</a>
        <a href="{{ route('vouchers.stats') }}">📊 Statistiken</a>
    </div>

    {{-- Übersicht neue Gutscheine --}}
    <div class="section">
        <h2>🎟 Neue Gutscheine</h2>
        <div class="grid">
            @foreach(\App\Models\Voucher::latest()->take(6)->get() as $voucher)
                <div class="card">
                    {!! QrCode::size(100)->generate(route('vouchers.redeem', $voucher->code)) !!}
                    <div class="code">{{ $voucher->code }}</div>
                    <div style="font-size: 0.8em; color: #888;">
                        {{ $voucher->redeemed ? '✅ Eingelöst' : '❌ Offen' }}
                    </div>
                    <a href="{{ route('vouchers.print', $voucher) }}" target="_blank" class="print-button">🖨️ Etikett drucken</a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Einlöse-Statistik: klassische Gutscheine --}}
    <div class="section">
        <h2>📊 Eingelöste Gutscheine (Code basiert)</h2>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Einlösedatum</th>
                    <th>Store</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Voucher::with('store')->where('redeemed', true)->latest('redeemed_at')->take(10)->get() as $voucher)
                    <tr>
                        <td>{{ $voucher->code }}</td>
                        <td>{{ optional($voucher->redeemed_at)->format('d.m.Y H:i') }}</td>
                        <td>{{ $voucher->store->name ?? '–' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Neue Store-QR-Scans --}}
    <div class="section">
        <h2>📎 Eingelöste Store-QRs</h2>
        <table>
            <thead>
                <tr>
                    <th>Store</th>
                    <th>Datum</th>
                    <th>Benutzer</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Redemption::with('store', 'user')->latest()->take(10)->get() as $r)
                    <tr>
                        <td>{{ $r->store->name ?? '–' }}</td>
                        <td>{{ $r->redeemed_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $r->user->name ?? 'Gast' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
