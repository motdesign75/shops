<!DOCTYPE html>
<html lang="de">
    <div style="margin-top: 4mm; font-size: 8pt;">GHG Gutschein</div>

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            width: 62mm;
            height: 29mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
            font-size: 10pt;
        }
        .qr {
            width: 25mm;
            height: 25mm;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .qr img {
            width: 100%;
            height: auto;
        }
        .code {
            margin-top: 2mm;
            word-break: break-word;
            text-align: center;
            font-size: 8pt;
        }
    </style>
</head>
<body>
    <div class="qr">
        <img src="data:image/png;base64,{{ $qrPng }}" alt="QR-Code">
    </div>
    <div class="code">{{ $code }}</div>
</body>
</html>
