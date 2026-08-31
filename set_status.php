<?php
$ip = $_GET['ip'];
$action = $_GET['action'];

if ($ip && $action) {
    $file = "data/status_" . md5($ip) . ".txt";
    if (!file_exists('data')) {
        mkdir('data', 0777, true);
    }
    $res1 = file_put_contents($file, $action);

    if ($ip === '127.0.0.1') {
        file_put_contents("data/status_" . md5('::1') . ".txt", $action);
    } elseif ($ip === '::1') {
        file_put_contents("data/status_" . md5('127.0.0.1') . ".txt", $action);
    }

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Command Executed</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; text-align: center; padding: 0; margin: 0; background-color: #f4f6f8; display: flex; align-items: center; justify-content: center; height: 100vh; }
            .card { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 90%; width: 400px; }
            .icon { font-size: 64px; margin-bottom: 20px; display: block; }
            h1 { color: #1a1f36; margin: 0 0 10px; font-size: 24px; }
            p { color: #4f566b; line-height: 1.5; margin-bottom: 20px; }
            .status-badge { display: inline-block; background: #e3f2fd; color: #0d47a1; padding: 8px 16px; border-radius: 20px; font-weight: 500; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase; }
            .btn { display: inline-block; background: #5469d4; color: white; border: none; padding: 12px 24px; border-radius: 4px; font-size: 16px; font-weight: 500; cursor: pointer; text-decoration: none; transition: background 0.2s; }
            .btn:hover { background: #4c5fbf; }
        </style>
    </head>
    <body>
        <div class="card">
            <span class="icon">✅</span>
            <h1>Command Sent</h1>
            <p>The user has been redirected successfully.</p>
            <div class="status-badge">Action: <?php echo htmlspecialchars($action); ?></div>
            <div style="margin-top: 30px;">
                <button onclick="window.close()" class="btn">Close Window</button>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "Missing parameters.";
}
?>