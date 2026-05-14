<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="theme-color" content="#3498db">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="CakeERP">
        <meta name="description" content="CakeERP - Sistem ERP untuk usaha kue dan bakery">
        <link rel="manifest" href="/manifest.json">
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎂</text></svg>">
        <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎂</text></svg>">
    <title><?= APP_NAME ?> - <?= $title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 60px;
            --primary-color: #3498db;
            --dark-bg: #2c3e50;
            --light-bg: #f8f9fa;
        }

        body {
            font-size: 14px;
            overflow-x: hidden;
        }

        /* Mobile-first sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -100%;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--dark-bg);
            z-index: 1050;
            transition: left 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.show {
            left: 0;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link:hover {
            background-color: #34495e;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: #fff;
        }

        .sidebar .brand {
            padding: 20px;
            color: #fff;
            font-size: 1.2rem;
            font-weight: bold;
            border-bottom: 1px solid #34495e;
        }

        /* Main content */
        .main-content {
            margin-left: 0;
            min-height: 100vh;
            background-color: var(--light-bg);
            transition: margin-left 0.3s ease;
        }

        @media (min-width: 768px) {
            .sidebar {
                left: 0;
            }

            .main-content {
                margin-left: var(--sidebar-width);
            }

            .sidebar-overlay {
                display: none !important;
            }
        }

        /* Header */
        .top-header {
            background-color: #fff;
            height: var(--header-height);
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark-bg);
            cursor: pointer;
            padding: 8px;
            border-radius: 4px;
        }

        .menu-toggle:hover {
            background-color: rgba(0,0,0,0.05);
        }

        /* Content area */
        .content-area {
            padding: 1rem;
            margin-top: var(--header-height);
        }

        @media (min-width: 768px) {
            .content-area {
                margin-top: 0;
            }
        }

        /* Cards */
        .card-stat {
            border-left: 4px solid;
            transition: transform 0.2s;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .card-stat.primary { border-left-color: #3498db; }
        .card-stat.success { border-left-color: #27ae60; }
        .card-stat.warning { border-left-color: #f39c12; }
        .card-stat.danger { border-left-color: #e74c3c; }

        /* Tables - horizontal scroll on mobile */
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        .table {
            font-size: 0.875rem;
        }

        @media (max-width: 767.98px) {
            .table thead {
                font-size: 0.75rem;
            }

            .table td, .table th {
                padding: 0.5rem;
                white-space: nowrap;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }

            .card-stat .fs-1 {
                font-size: 1.5rem !important;
            }

            h1 {
                font-size: 1.5rem;
            }

            h2 {
                font-size: 1.25rem;
            }
        }

        /* Touch-friendly tap targets */
        .nav-link, .btn, .form-control, .form-select, .card {
            min-height: 44px;
            touch-action: manipulation;
        }

        /* Prevent text selection on buttons */
        button {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Focus styles for accessibility */
        .btn:focus, .form-control:focus, .form-select:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* Loading skeleton (optional for future use) */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body>
    <!-- Mobile sidebar overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="brand d-flex align-items-center">
            <span class="me-2">🎂</span>
            <span><?= APP_NAME ?></span>
            <button class="btn btn-link text-white ms-auto d-md-none" onclick="toggleSidebar()" style="font-size: 1.5rem;">
                &times;
            </button>
        </div>
        <div class="position-sticky">
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'products' ? 'active' : '' ?>" href="<?= BASE_URL ?>products">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'ingredients' ? 'active' : '' ?>" href="<?= BASE_URL ?>ingredients">
                        <i class="bi bi-egg-fried"></i> Bahan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'stock-adjustment' ? 'active' : '' ?>" href="<?= BASE_URL ?>stock-adjustment">
                        <i class="bi bi-arrow-left-right"></i> Stok Adj
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'customers' ? 'active' : '' ?>" href="<?= BASE_URL ?>customers">
                        <i class="bi bi-people"></i> Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'suppliers' ? 'active' : '' ?>" href="<?= BASE_URL ?>suppliers">
                        <i class="bi bi-truck"></i> Supplier
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'purchases' ? 'active' : '' ?>" href="<?= BASE_URL ?>purchases">
                        <i class="bi bi-cart-plus"></i> Pembelian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'sales' ? 'active' : '' ?>" href="<?= BASE_URL ?>sales">
                        <i class="bi bi-cash-stack"></i> Penjualan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'invoices' ? 'active' : '' ?>" href="<?= BASE_URL ?>invoices">
                        <i class="bi bi-file-earmark-text"></i> Faktur
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'productions' ? 'active' : '' ?>" href="<?= BASE_URL ?>productions">
                        <i class="bi bi-gear"></i> Produksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>reports/sales">
                        <i class="bi bi-bar-chart"></i> Laporan
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link <?= $activePage == 'users' ? 'active' : '' ?>" href="<?= BASE_URL ?>users">
                        <i class="bi bi-gear-fill"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'profile' ? 'active' : '' ?>" href="<?= BASE_URL ?>profile">
                        <i class="bi bi-person"></i> Profil
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="<?= BASE_URL ?>logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div class="d-flex align-items-center">
                <button class="menu-toggle d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 ms-2 d-md-none"><?= APP_NAME ?></h5>
            </div>

            <div class="user-info">
                <div class="user-avatar d-none d-sm-block">
                    <?= strtoupper(substr($_SESSION['full_name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="d-none d-sm-block text-end">
                    <div class="fw-bold"><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></div>
                    <small class="text-muted"><?= ucfirst($_SESSION['role'] ?? '') ?></small>
                </div>
                <small class="text-muted d-none d-md-block ms-3">
                    <?= date('d M H:i') ?>
                </small>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $_SESSION['success'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

    <!-- Offline Indicator -->
    <div class="offline-indicator" id="offlineIndicator">
        <i class="bi bi-wifi-off"></i> Offline Mode
    </div>

    <!-- Install PWA Banner (shows when PWA is installable) -->
    <div class="modal fade" id="installModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div style="font-size: 3rem;">🎂</div>
                    <h5 class="mt-3">Install CakeERP App</h5>
                    <p class="text-muted">Install this app on your home screen for quick and easy access.</p>
                    <button class="btn btn-primary" id="installBtn">
                        <i class="bi bi-download"></i> Install App
                    </button>
                    <button class="btn btn-outline-secondary ms-2" data-bs-dismiss="modal">Not now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Close sidebar on resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                document.getElementById('sidebar').classList.remove('show');
                document.getElementById('sidebarOverlay').classList.remove('show');
            }
        });

        // Service Worker Registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then((reg) => {
                        console.log('Service Worker registered:', reg);
                    })
                    .catch((err) => {
                        console.log('Service Worker registration failed:', err);
                    });
            });
        }

        // Offline detection
        window.addEventListener('online', () => {
            document.getElementById('offlineIndicator').classList.remove('show');
        });

        window.addEventListener('offline', () => {
            document.getElementById('offlineIndicator').classList.add('show');
        });

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                new bootstrap.Alert(alert).close();
            }, 5000);
        });

        // Number formatting for inputs
        document.querySelectorAll('.number-format').forEach(el => {
            el.addEventListener('blur', function() {
                let val = this.value.replace(/[^\d]/g, '');
                if (val) {
                    this.value = Number(val).toLocaleString('id-ID');
                }
            });

            el.addEventListener('focus', function() {
                this.value = this.value.replace(/[^\d]/g, '');
            });
        });

        // Prevent zoom on input focus in iOS
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => {
                if (navigator.userAgent.includes('iPhone') || navigator.userAgent.includes('iPad')) {
                    document.body.style.zoom = '1';
                }
            });
        });

        // PWA Install Banner
        let deferredPrompt;
        const installModal = new bootstrap.Modal(document.getElementById('installModal'));

        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent Chrome 67 and earlier from automatically showing the prompt
            e.preventDefault();
            // Stash the event so it can be triggered later.
            deferredPrompt = e;
            // Show our custom install UI
            setTimeout(() => {
                installModal.show();
            }, 3000); // Show after 3 seconds
        });

        document.getElementById('installBtn').addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    console.log('User accepted the A2HS prompt');
                }
                deferredPrompt = null;
                installModal.hide();
            }
        });

        // Hide install banner if already installed
        window.addEventListener('appinstalled', () => {
            installModal.hide();
            console.log('PWA was installed');
        });
    </script>
</body>
</html>
