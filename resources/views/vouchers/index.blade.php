<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Gutscheine QR-Codes</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
        .voucher {
            text-align: center;
            border: 1px solid #ddd;
            padding: 1rem;
            border-radius: 8px;
        }
        .code {
            font-size: 0.75rem;
            word-break: break-word;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <h1>Gutscheine mit QR-Code</h1>

    <div class="grid">
        @foreach($vouchers as $voucher)
            <div class="voucher">
                {!! QrCode::size(120)->generate(route('vouchers.redeem', $voucher->code)) !!}
                <div class="code">{{ $voucher->code }}</div>
            </div>
        @endforeach
    </div>
</body>
</html>
