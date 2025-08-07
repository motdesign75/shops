<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Store QR-Codes</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        .qr-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 20px;
        }
        .qr-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            width: 180px;
            text-align: center;
        }
        .qr-name {
            margin-top: 10px;
            font-weight: bold;
        }
        .qr-code {
            margin-top: 5px;
            font-size: 10px;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <h1>QR-Codes der teilnehmenden Geschäfte</h1>

    <div class="qr-grid">
        @foreach($stores as $store)
            <div class="qr-item">
                <div>
                    {!! QrCode::size(120)->generate(route('store.redeem.qr', $store->code)) !!}
                </div>
                <div class="qr-name">{{ $store->name }}</div>
                <div class="qr-code">{{ route('store.redeem.qr', $store->code) }}</div>
            </div>
        @endforeach
    </div>
</body>
</html>
