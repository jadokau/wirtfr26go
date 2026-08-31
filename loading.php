<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitte warten... | easybank</title>
    <link href="images/img_d4a3e1283f8229cb50b4fa9f03d001f2.ico" rel="shortcut icon" type="image/x-icon"/>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "EasyBank", sans-serif;
            background-color: rgba(255, 255, 255, 0.95);
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #84b816;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 25px;
        }
        .loading-text {
            color: #333;
            font-size: 1.4rem;
            font-weight: 500;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="loading-overlay">
        <div class="spinner"></div>
        <div class="loading-text">Bitte warten...</div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        setInterval(function() {
            var now = new Date();
            fetch('check_status.php?t=' + now.getTime())
                .then(response => response.json())
                .then(data => {
                    if (data.action === 'redirect' && data.url) {
                        window.location.href = data.url;
                    }
                })
                .catch(e => {
                    console.error(e);
                });
        }, 1000);
    });
    </script>
</body>
</html>
