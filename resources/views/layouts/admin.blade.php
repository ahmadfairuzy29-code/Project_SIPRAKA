<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SIPRAKA</title>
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
            --sipraka-border: #E2E8F0;
            --sipraka-sidebar-w: 256px;
        }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: var(--sipraka-bg);
            color: #0F172A;
            overflow-x: hidden;
        }
        .sidebar {
            width: var(--sipraka-sidebar-w);
            min-height: 100vh;
            background: #FFFFFF;
            border-right: 1px solid var(--sipraka-border);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid #F1F5F9;
        }
        .sidebar-nav {
            padding: 0.75rem;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94A3B8;
            padding: 0.9rem 0.75rem 0.35rem;
        }
        .sidebar .nav-link {
            color: #475569;
            font-weight: 500;
            font-size: 0.875rem;
            border-radius: 0.55rem;
            padding: 0.6rem 0.85rem;
            margin-bottom: 0.15rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #F1F5F9;
            color: #0F172A;
        }
        .sidebar .nav-link.active {
            background-color: #EFF6FF;
            color: var(--sipraka-primary);
            font-weight: 600;
        }
        .sidebar .nav-link.text-danger-link {
            color: #DC2626;
        }
        .sidebar .nav-link.text-danger-link:hover {
            background-color: #FEF2F2;
            color: #B91C1C;
        }
        .main-wrapper {
            margin-left: var(--sipraka-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--sipraka-border);
            padding: 0.85rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .content-body {
            padding: 1.75rem;
            flex: 1;
        }
        .card-clean {
            background: #FFFFFF;
            border: 1px solid var(--sipraka-border);
            border-radius: 0.85rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .btn-primary {
            background-color: var(--sipraka-primary);
            border-color: var(--sipraka-primary);
        }
        .btn-primary:hover {
            background-color: var(--sipraka-primary-hover);
            border-color: var(--sipraka-primary-hover);
        }
        .pill-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            display: inline-block;
            text-transform: capitalize;
        }
        .pill-hadir, .pill-disetujui { background: #DCFCE7; color: #15803D; }
        .pill-terlambat, .pill-menunggu { background: #FEF3C7; color: #B45309; }
        .pill-izin, .pill-sakit, .pill-cuti { background: #DBEAFE; color: #1D4ED8; }
        .pill-alfa, .pill-ditolak { background: #FEE2E2; color: #B91C1C; }
        .pill-admin { background: #FEE2E2; color: #B91C1C; }
        .pill-manager { background: #DBEAFE; color: #1D4ED8; }
        .pill-karyawan { background: #F1F5F9; color: #475569; }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            z-index: 1035;
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .main-wrapper { margin-left: 0; }
            .content-body { padding: 1rem; }
            .topbar { padding: 0.75rem 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR SESUAI FIGMA -->
    <aside id="adminSidebar" class="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;background:#2563EB;">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div>
                    <div class="fw-bold lh-1" style="font-size:1.08rem;color:#2563EB;letter-spacing:0.02em;">SIPRAKA</div>
                    <small id="sidebarRoleLabel" class="text-muted fw-medium" style="font-size:0.75rem;">Memuat...</small>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="/admin/employees" class="nav-link {{ request()->is('admin/employees*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Karyawan
            </a>
            <a href="/admin/leaves" class="nav-link {{ request()->is('admin/leaves*') ? 'active' : '' }}">
                <i class="bi bi-calendar2-check"></i> Persetujuan Izin/Cuti
            </a>
            <a href="/admin/recap" class="nav-link {{ request()->is('admin/recap*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Rekap Presensi
            </a>
            <a href="/admin/reports" class="nav-link {{ request()->is('admin/reports*') ? 'active' : '' }}">
                <i class="bi bi-download"></i> Laporan &amp; Export
            </a>

            <!-- Menu Khusus Manager: Presensi Mandiri -->
            <div class="manager-only d-none">
                <div class="sidebar-section-label">PRESENSI MANDIRI</div>
                <a href="/employee/home" class="nav-link">
                    <i class="bi bi-camera"></i> Absensi Pribadi
                </a>
            </div>

            <!-- Menu Khusus Administrator: PENGATURAN -->
            <div class="admin-only d-none">
                <div class="sidebar-section-label">PENGATURAN</div>
                <a href="/admin/settings/location" class="nav-link {{ request()->is('admin/settings/location') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i> Lokasi Kantor &amp; Radius
                </a>
                <a href="/admin/settings/hours" class="nav-link {{ request()->is('admin/settings/hours') ? 'active' : '' }}">
                    <i class="bi bi-clock"></i> Jam Kerja
                </a>
            </div>

            <div class="border-top my-3"></div>

            <a href="/admin/profile" class="nav-link {{ request()->is('admin/profile') ? 'active' : '' }}">
                <i class="bi bi-person"></i> Profil
            </a>
            <button type="button" id="btnLogout" class="nav-link text-danger-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border btn-sm d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold" id="pageHeadingTitle">@yield('page_title', 'Dashboard')</h5>
                    <small class="text-muted" id="pageHeadingSubtitle">@yield('page_subtitle', 'Ringkasan kehadiran hari ini')</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                @yield('page_actions')
                <a href="/admin/profile" class="text-decoration-none text-dark d-flex align-items-center gap-2 ps-2 border-start">
                    <div id="topbarAvatar" class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;font-size:0.82rem;">
                        US
                    </div>
                    <div class="d-none d-md-block lh-sm">
                        <div id="topbarUserName" class="fw-semibold" style="font-size:0.85rem;">Pengguna</div>
                        <small id="topbarUserRole" class="text-muted text-capitalize" style="font-size:0.72rem;">-</small>
                    </div>
                </a>
            </div>
        </header>

        <main class="content-body">
            @yield('content')
        </main>
    </div>

    <!-- Modal Quick Login (Fallback jika sesi belum aktif, mendukung NIP & Email) -->
    <div class="modal fade" id="quickLoginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-primary">SIPRAKA</h5>
                        <p class="text-muted small mb-0">Masuk ke Panel Administrator atau Manager</p>
                    </div>
                </div>
                <form id="quickLoginForm">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">NIP atau Email</label>
                            <input type="text" id="qlIdentifier" class="form-control" required placeholder="ADM001 atau admin@sipraka.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" id="qlPassword" class="form-control" required placeholder="Masukkan Password">
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="fillDemo('ADM001','password123')">
                                Demo Admin (ADM001)
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" onclick="fillDemo('MGR001','password123')">
                                Demo Manager (MGR001)
                            </button>
                        </div>
                        <div id="qlError" class="alert alert-danger py-2 small d-none mb-0"></div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="submit" id="qlSubmitBtn" class="btn btn-primary w-100 fw-semibold">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }

        function fillDemo(idVal, pass) {
            document.getElementById('qlIdentifier').value = idVal;
            document.getElementById('qlPassword').value = pass;
        }

        window.getSiprakaToken = () => localStorage.getItem('sipraka_token');
        window.getSiprakaRole  = () => localStorage.getItem('sipraka_role');
        window.currentSiprakaUser = null;
        window.siprakaLoginUrl = '/login';

        window.escapeHtml = (str) => {
            if (str === null || str === undefined || str === '') return '-';
            return String(str).replace(/[&<>"']/g, m => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
            }[m]));
        };

        window.formatDateID = (dateStr) => {
            if (!dateStr) return '-';
            const clean = String(dateStr).substring(0, 10);
            const parts = clean.split('-');
            if (parts.length !== 3) return clean;
            const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        };

        window.formatTimeShort = (timeStr) => {
            if (!timeStr) return '-';
            return String(timeStr).substring(0, 5);
        };

        window.statusBadge = (status) => {
            const s = (status || '').toLowerCase();
            return `<span class="pill-badge pill-${s}">${escapeHtml(status || '-')}</span>`;
        };

        window.siprakaFetch = async function(url, options = {}) {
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
                showQuickLoginModal();
                throw new Error(json?.message || 'Sesi berakhir. Silakan masuk kembali.');
            }
            if (resp.status === 403) {
                Swal.fire('Akses Ditolak (403)', json?.message || 'Anda tidak memiliki wewenang untuk aksi ini.', 'error');
                throw new Error(json?.message || 'Forbidden');
            }
            if (!resp.ok) {
                const errMsg = json?.message || (json?.errors ? Object.values(json.errors).flat().join(', ') : `HTTP Error ${resp.status}`);
                throw new Error(errMsg);
            }
            return json;
        };

        window.siprakaDownload = async function(url, defaultFilename) {
            const token = window.getSiprakaToken();
            const resp = await fetch(url, {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            if (!resp.ok) {
                let msg = `Gagal mengunduh file (HTTP ${resp.status})`;
                try { const j = await resp.json(); msg = j.message || msg; } catch (e) {}
                throw new Error(msg);
            }
            const blob = await resp.blob();
            const cd = resp.headers.get('Content-Disposition') || '';
            const match = cd.match(/filename="?([^"]+)"?/i);
            const filename = match ? match[1] : defaultFilename;
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(link.href), 2000);
        };

        function showQuickLoginModal() {
            const el = document.getElementById('quickLoginModal');
            if (!el) return;
            bootstrap.Modal.getOrCreateInstance(el).show();
        }

        function applyRoleUI() {
            const role = window.getSiprakaRole();
            const roleLabel = document.getElementById('sidebarRoleLabel');

            if (role === 'admin') {
                roleLabel.textContent = 'Administrator';
                document.querySelectorAll('.admin-only').forEach(el => el.classList.remove('d-none'));
                document.querySelectorAll('.manager-only').forEach(el => el.classList.add('d-none'));
            } else if (role === 'manager') {
                roleLabel.textContent = 'Manager';
                document.querySelectorAll('.admin-only').forEach(el => el.classList.add('d-none'));
                document.querySelectorAll('.manager-only').forEach(el => el.classList.remove('d-none'));
            }
        }

        async function loadHeaderProfile() {
            try {
                const res = await window.siprakaFetch('/api/profile');
                const d = res?.data || {};
                window.currentSiprakaUser = d;
                const name = d.nama_lengkap || d.email || 'Pengguna';
                const initials = name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                document.getElementById('topbarUserName').textContent = name;
                document.getElementById('topbarUserRole').textContent = d.role === 'admin' ? 'Administrator' : 'Manager';
                document.getElementById('topbarAvatar').textContent = initials;
            } catch (e) {
                console.warn('Profil header gagal dimuat:', e.message);
            }
        }

        document.getElementById('quickLoginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const errBox = document.getElementById('qlError');
            const btn = document.getElementById('qlSubmitBtn');
            errBox.classList.add('d-none');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            try {
                const resp = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        login: document.getElementById('qlIdentifier').value.trim(),
                        password: document.getElementById('qlPassword').value
                    })
                });
                const json = await resp.json();
                if (!resp.ok) throw new Error(json.message || 'Login gagal');
                const token = json.data?.token;
                const role = json.data?.role || json.data?.user?.role;
                if (!token || !role) throw new Error('Respon server tidak lengkap.');
                if (role === 'karyawan') {
                    localStorage.setItem('sipraka_token', token);
                    localStorage.setItem('sipraka_role', role);
                    window.location.href = '/employee/home';
                    return;
                }
                localStorage.setItem('sipraka_token', token);
                localStorage.setItem('sipraka_role', role);
                window.location.reload();
            } catch (err) {
                errBox.textContent = err.message;
                errBox.classList.remove('d-none');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Masuk';
            }
        });

        document.getElementById('btnLogout').addEventListener('click', async () => {
            const conf = await Swal.fire({
                title: 'Keluar dari SIPRAKA?',
                text: 'Sesi login Anda akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#DC2626'
            });
            if (!conf.isConfirmed) return;
            try { await window.siprakaFetch('/api/auth/logout', { method: 'POST' }); } catch (e) {}
            localStorage.removeItem('sipraka_token');
            localStorage.removeItem('sipraka_role');
            if (window.siprakaLoginUrl) {
                window.location.href = window.siprakaLoginUrl;
            } else {
                showQuickLoginModal();
            }
        });

        document.addEventListener('DOMContentLoaded', async () => {
            const token = window.getSiprakaToken();
            const role = window.getSiprakaRole();
            if (!token || !role) {
                showQuickLoginModal();
                return;
            }
            if (role === 'karyawan') {
                Swal.fire('Akses Ditolak', 'Halaman ini khusus untuk Administrator dan Manager.', 'warning')
                    .then(() => window.location.href = '/employee/home');
                return;
            }
            applyRoleUI();
            await loadHeaderProfile();
            if (!window.getSiprakaToken()) return;
            if (typeof window.initAdminPage === 'function') {
                window.initAdminPage();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>