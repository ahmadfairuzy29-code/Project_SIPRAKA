<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPRAKA') — SIPRAKA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sipraka-primary: #2563EB;
            --sipraka-primary-hover: #1D4ED8;
            --sipraka-bg: #F8FAFC;
        }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: var(--sipraka-bg);
            color: #0F172A;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }
        .mobile-shell {
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            background: #FFFFFF;
            box-shadow: 0 0 24px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
        }
        .btn-primary {
            background-color: var(--sipraka-primary);
            border-color: var(--sipraka-primary);
            border-radius: 0.65rem;
            padding: 0.68rem 1rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: var(--sipraka-primary-hover);
            border-color: var(--sipraka-primary-hover);
        }
        .form-control {
            border-radius: 0.65rem;
            padding: 0.65rem 0.9rem;
            border-color: #CBD5E1;
            font-size: 0.92rem;
        }
        .form-control:focus {
            border-color: var(--sipraka-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }
        .brand-logo {
            width: 56px;
            height: 56px;
            border-radius: 1rem;
            background: var(--sipraka-primary);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="mobile-shell">
        <div id="offlineBanner" class="bg-danger text-white text-center py-2 px-3 small fw-medium d-none">
            <i class="bi bi-wifi-off me-1"></i>Koneksi internet terputus. Periksa jaringan Anda.
        </div>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function syncAuthOffline() {
            document.getElementById('offlineBanner').classList.toggle('d-none', navigator.onLine);
        }
        window.addEventListener('online', syncAuthOffline);
        window.addEventListener('offline', syncAuthOffline);
        syncAuthOffline();
    </script>
    @stack('scripts')
</body>
</html>