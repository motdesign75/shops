<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Gutschein-Scanner</title>
    <script src="https://unpkg.com/html5-qrcode" defer></script>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
        }
        #reader {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <h1>🎫 Gutschein-Scanner</h1>
    <div id="reader"></div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function handleScanSuccess(decodedText) {
                window.location.href = `/vouchers/redeem/${encodeURIComponent(decodedText)}`;
            }

            const html5QrCode = new Html5Qrcode("reader");

            Html5Qrcode.getCameras().then(cameras => {
                if (cameras.length) {
                    html5QrCode.start(
                        cameras[0].id,
                        { fps: 10, qrbox: 250 },
                        handleScanSuccess
                    );
                } else {
                    alert("Keine Kamera gefunden.");
                }
            }).catch(err => {
                alert("Kamera konnte nicht gestartet werden.");
            });
        });
    </script>
</body>
</html>
