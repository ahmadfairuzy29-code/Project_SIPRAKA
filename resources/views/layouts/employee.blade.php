<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — SIPRAKA</title>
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
            background-color: #E2E8F0;
            color: #0F172A;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }
        .app-shell {
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            background: var(--sipraka-bg);
            position: relative;
            padding-bottom: 82px;
            box-shadow: 0 0 28px rgba(15, 23, 42, 0.08);
        }
        .emp-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 0.9rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .btn-primary {
            background-color: var(--sipraka-primary);
            border-color: var(--sipraka-primary);
            border-radius: 0.65rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: var(--sipraka-primary-hover);
            border-color: var(--sipraka-primary-hover);
        }
        .pill-badge {
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            display: inline-block;
            text-transform: capitalize;
        }
        .pill-hadir, .pill-disetujui { background: #DCFCE7; color: #15803D; }
        .pill-terlambat, .pill-menunggu { background: #FEF3C7; color: #B45309; }
        .pill-izin, .pill-sakit, .pill-cuti { background: #DBEAFE; color: #1D4ED8; }
        .pill-alfa, .pill-ditolak { background: #FEE2E2; color: #B91C1C; }
        .pill-belum { background: #F1F5F9; color: #475569; }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border-top: 1px solid #E2E8F0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 0.45rem 0.25rem;
            z-index: 1030;
        }
        .bottom-nav a {
            text-decoration: none;
            color: #64748B;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.15rem;
            font-size: 0.72rem;
            font-weight: 500;
            padding: 0.25rem 0;
            border-radius: 0.5rem;
        }
        .bottom-nav a i { font-size: 1.2rem; }
        .bottom-nav a.active {
            color: var(--sipraka-primary);
            font-weight: 600;
        }
        .offline-strip {
            background: #DC2626;
            color: #FFFFFF;
            font-size: 0.78rem;
            padding: 0.45rem 1rem;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1040;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <div id="empOfflineBanner" class="offline-strip d-none">
            <i class="bi bi-wifi-off me-1"></i>Koneksi internet terputus. Periksa jaringan Wi-Fi / Data Seluler Anda.
        </div>

        <!-- Banner Pintasan Kembali ke Panel Manager (khusus role: manager) -->
        <div id="managerSwitchBar" class="bg-primary-subtle border-bottom px-3 py-2 d-none justify-content-between align-items-center small">
            <span class="text-primary fw-semibold"><i class="bi bi-person-badge me-1"></i>Mode Presensi Manager</span>
            <a href="/admin/dashboard" class="btn btn-primary btn-sm py-0 px-2" style="font-size:0.75rem;">Panel Manager</a>
        </div>

        <main class="p-3">
            @yield('content')
        </main>

        <!-- Bottom Navigation Bar (4 Tab Sesuai Figma) -->
        @if(!View::hasSection('hide_bottom_nav'))
        <nav class="bottom-nav">
            <a href="/employee/home" class="{{ request()->is('employee/home') || request()->is('employee/check-*') ? 'active' : '' }}">
                <i class="bi bi-house{{ request()->is('employee/home') ? '-fill' : '' }}"></i>
                <span>Beranda</span>
            </a>
            <a href="/employee/history" class="{{ request()->is('employee/history*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="/employee/leaves" class="{{ request()->is('employee/leaves*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text{{ request()->is('employee/leaves*') ? '-fill' : '' }}"></i>
                <span>Izin</span>
            </a>
            <a href="/employee/profile" class="{{ request()->is('employee/profile*') ? 'active' : '' }}">
                <i class="bi bi-person{{ request()->is('employee/profile*') ? '-fill' : '' }}"></i>
                <span>Profil</span>
            </a>
        </nav>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.getSiprakaToken = () => localStorage.getItem('sipraka_token');
        window.getSiprakaRole  = () => localStorage.getItem('sipraka_role');

        window.escapeHtml = (str) => {
            if (str === null || str === undefined || str === '') return '-';
            return String(str).replace(/[&<>"']/g, m => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
            }[m]));
        };

        window.formatDateID = (dateStr, withWeekday = false) => {
            if (!dateStr) return '-';
            const clean = String(dateStr).substring(0, 10);
            const parts = clean.split('-');
            if (parts.length !== 3) return clean;
            const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            const opts = withWeekday
                ? { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }
                : { day: 'numeric', month: 'short', year: 'numeric' };
            return d.toLocaleDateString('id-ID', opts);
        };

        window.formatTimeShort = (t) => t ? String(t).substring(0, 5) : '-';

        window.statusBadge = (status) => {
            const s = (status || '').toLowerCase();
            if (!s) return '<span class="pill-badge pill-belum">Belum Absen</span>';
            return `<span class="pill-badge pill-${s}">${escapeHtml(status)}</span>`;
        };

        window.siprakaFetch = async function(url, options = {}) {
            if (!navigator.onLine) {
                throw new Error('Koneksi internet Anda terputus. Periksa jaringan Wi-Fi/Data Seluler.');
            }
            const token = window.getSiprakaToken();
            const isFormData = options.body instanceof FormData;
            const headers = Object.assign({
                'Accept': 'application/json',
                ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
                ...(token ? { 'Authorization': 'Bearer ' + token } : {})
            }, options.headers || {});

            const resp = await fetch(url, { ...options, headers });
            let json = null;
            try { json = await resp.json(); } catch (e) {}

            if (resp.status === 401) {
                localStorage.removeItem('sipraka_token');
                localStorage.removeItem('sipraka_role');
                window.location.href = '/login';
                throw new Error('Sesi Anda berakhir. Silakan login kembali.');
            }
            if (!resp.ok) {
                const msg = json?.message || (json?.errors ? Object.values(json.errors).flat().join(', ') : `HTTP Error ${resp.status}`);
                throw new Error(msg);
            }
            return json;
        };

        function syncEmpOffline() {
            const offline = !navigator.onLine;
            document.getElementById('empOfflineBanner').classList.toggle('d-none', !offline);
            if (typeof window.onNetworkStatusChange === 'function') {
                window.onNetworkStatusChange(!offline);
            }
        }
        window.addEventListener('online', syncEmpOffline);
        window.addEventListener('offline', syncEmpOffline);

        document.addEventListener('DOMContentLoaded', () => {
            syncEmpOffline();
            const token = window.getSiprakaToken();
            const role = window.getSiprakaRole();
            if (!token || !role) {
                window.location.href = '/login';
                return;
            }
            if (role === 'admin') {
                window.location.href = '/admin/dashboard';
                return;
            }
            if (role === 'manager') {
                const bar = document.getElementById('managerSwitchBar');
                bar.classList.remove('d-none');
                bar.classList.add('d-flex');
            }
            if (typeof window.initEmployeePage === 'function') {
                window.initEmployeePage();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>