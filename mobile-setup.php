<?php
// Show network info for mobile access
$hostname = gethostname();
$ips = gethostbyname($hostname);

// Get all IPs
$allIps = [];
if (function_exists('shell_exec')) {
    $output = shell_exec('ipconfig 2>nul || ifconfig 2>nul');
    preg_match_all('/IPv4.*?(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
    if (!empty($matches[1])) {
        $allIps = array_unique($matches[1]);
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CakeERP - Network Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .setup-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }

        .ip-display {
            background: #f8f9fa;
            border: 2px dashed #3498db;
            padding: 1.5rem;
            border-radius: 10px;
            font-size: 1.5rem;
            text-align: center;
            margin: 1rem 0;
            font-family: monospace;
        }

        .step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .step-number {
            background: #3498db;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .qr-code {
            text-align: center;
            padding: 1rem;
        }

        .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 30px;
        }

        .status-dot {
            height: 10px;
            width: 10px;
            background-color: #27ae60;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="text-center mb-4">
            <div style="font-size: 4rem;">🎂</div>
            <h1>CakeERP Mobile Setup</h1>
            <p class="text-muted">Follow these steps to access from your Android device</p>
        </div>

        <?php if (!empty($allIps)): ?>
        <div class="alert alert-success">
            <span class="status-dot"></span>
            <strong>Server is running!</strong> PHP development server active on port 8000
        </div>

        <div class="step">
            <div class="step-number">1</div>
            <div class="flex-grow-1">
                <h5>Connect to the same WiFi</h5>
                <p class="mb-0 text-muted">Make sure your Android device is on the same network as this computer</p>
            </div>
        </div>

        <div class="step">
            <div class="step-number">2</div>
            <div class="flex-grow-1">
                <h5>Use this URL on your Android:</h5>
                <div class="ip-display">
                    http://<?= htmlspecialchars($allIps[0]) ?>:8000
                </div>
                <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard()">
                    <i class="bi bi-clipboard"></i> Copy URL
                </button>
            </div>
        </div>

        <div class="step">
            <div class="step-number">3</div>
            <div class="flex-grow-1">
                <h5>Open in Chrome</h5>
                <p class="mb-0 text-muted">Open Chrome on your Android and paste the URL</p>
            </div>
        </div>

        <div class="step">
            <div class="step-number">4</div>
            <div class="flex-grow-1">
                <h5>Install as App</h5>
                <p class="mb-0 text-muted">Tap the menu (⋮) → "Add to Home screen"</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-phone" style="font-size: 2rem; color: #3498db;"></i>
                        <h6 class="mt-2">Quick Access</h6>
                        <a href="http://<?= htmlspecialchars($allIps[0]) ?>:8000" target="_blank" class="btn btn-primary btn-sm">
                            Open on Device
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-qr-code" style="font-size: 2rem; color: #27ae60;"></i>
                        <h6 class="mt-2">QR Code</h6>
                        <small class="text-muted">Scan with your phone camera</small>
                    </div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>Cannot detect IP address</strong>
            <p class="mb-0 mt-2">Please manually find your local IP:</p>
            <ol class="mb-0 mt-2">
                <li>Open Command Prompt</li>
                <li>Type: <code>ipconfig</code></li>
                <li>Look for "IPv4 Address" (usually 192.168.x.x or 10.0.x.x)</li>
            </ol>
        </div>
        <?php endif; ?>

        <hr class="my-4">

        <div class="text-center text-muted small">
            <p><strong>Login credentials:</strong><br>
            Username: admin<br>
            Password: admin123</p>

            <p class="mt-3">
                <a href="/dashboard" class="btn btn-primary btn-install">
                    Go to Dashboard
                </a>
            </p>
        </div>
    </div>

    <script>
    function copyToClipboard() {
        const url = "http://<?= htmlspecialchars($allIps[0] ?? 'YOUR-IP') ?>:8000";
        navigator.clipboard.writeText(url).then(() => {
            alert('URL copied! Paste it in Chrome on your Android device.');
        });
    }

    // Auto-detect if accessed via localhost and show banner
    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        console.log('Access via localhost - mobile access requires local IP');
    }
    </script>
</body>
</html>
