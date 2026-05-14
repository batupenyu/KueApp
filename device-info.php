<?php
// Device detection helper for debugging
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isMobile = preg_match('/Mobile|Android|iPhone|iPad/', $userAgent);
$isTablet = preg_match('/Tablet|iPad/', $userAgent);
$isDesktop = !$isMobile;

// Get client IP
$clientIP = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

// Get server IP
$serverIP = $_SERVER['SERVER_ADDR'] ?? gethostbyname(gethostname());

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Info - CakeERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; padding: 2rem; }
        .info-card { background: white; border-radius: 10px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .badge { font-size: 0.9rem; padding: 0.5em 1em; }
        pre { background: #f8f9fa; padding: 1rem; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="info-card">
            <h2><i class="bi bi-phone"></i> Device Information</h2>
            <p class="text-muted">This page shows details about your current device/connection.</p>
        </div>

        <div class="info-card">
            <h5>🖥️ Device Type</h5>
            <?php if ($isMobile): ?>
                <span class="badge bg-primary">Mobile</span>
            <?php elseif ($isTablet): ?>
                <span class="badge bg-info">Tablet</span>
            <?php else: ?>
                <span class="badge bg-success">Desktop</span>
            <?php endif; ?>
            <p class="mt-2"><strong>User Agent:</strong><br>
            <small class="text-muted"><?= htmlspecialchars(substr($userAgent, 0, 100)) ?>...</small></p>
        </div>

        <div class="info-card">
            <h5>🌐 Network</h5>
            <p><strong>Your IP:</strong> <code><?= htmlspecialchars($clientIP) ?></code></p>
            <p><strong>Server IP:</strong> <code><?= htmlspecialchars($serverIP) ?></code></p>
            <?php if ($_SERVER['HTTP_HOST']): ?>
                <p><strong>Host:</strong> <code><?= htmlspecialchars($_SERVER['HTTP_HOST']) ?></code></p>
            <?php endif; ?>
        </div>

        <div class="info-card">
            <h5>📱 Mobile Access URL</h5>
            <p>Use this URL on your Android:</p>
            <div class="input-group">
                <input type="text" class="form-control" readonly
                       value="http://<?= htmlspecialchars($serverIP) ?>:8000"
                       id="mobileUrl">
                <button class="btn btn-outline-primary" onclick="copyUrl()">
                    <i class="bi bi-clipboard"></i> Copy
                </button>
            </div>
            <small class="text-muted mt-1 d-block">
                Make sure your phone is on same WiFi as this computer.
            </small>
        </div>

        <div class="info-card">
            <h5>🔍 Quick Links</h5>
            <div class="d-flex flex-column gap-2">
                <a href="/" class="btn btn-outline-primary">Go to Dashboard</a>
                <a href="/mobile-setup.php" class="btn btn-outline-info">Mobile Setup Guide</a>
                <a href="/manifest.json" class="btn btn-outline-secondary">PWA Manifest</a>
            </div>
        </div>

        <div class="info-card">
            <h5>📋 Checklist for Mobile Setup</h5>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check1">
                <label class="form-check-label" for="check1">
                    Server is running (see PHP window)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check2">
                <label class="form-check-label" for="check2">
                    Database installed (install.php ran)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check3">
                <label class="form-check-label" for="check3">
                    Android connected to same WiFi
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check4">
                <label class="form-check-label" for="check4">
                    Chrome open with URL above
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check5">
                <label class="form-check-label" for="check5">
                    Can login with admin/admin123
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check6">
                <label class="form-check-label" for="check6">
                    Sidebar opens/closes on mobile
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="check7">
                <label class="form-check-label" for="check7">
                    "Add to Home screen" works
                </label>
            </div>
        </div>

        <div class="text-center text-muted small mt-4">
            <p>CakeERP v1.0 | Mobile-Ready ERP System</p>
            <p>See MOBILE.md for full documentation</p>
        </div>
    </div>

    <script>
    function copyUrl() {
        const url = document.getElementById('mobileUrl').value;
        navigator.clipboard.writeText(url).then(() => {
            alert('URL copied! Paste in Chrome on your Android.');
        });
    }

    // Auto-check if accessed from mobile
    if (/iPhone|iPad|iPod|Android|webOS|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        console.log('Accessing from mobile device');
        // Could auto-show install banner here
    }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
