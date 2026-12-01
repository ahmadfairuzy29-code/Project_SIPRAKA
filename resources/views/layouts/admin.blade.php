<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Manajemen') — SIPRAKA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sipraka-primary: #2563EB;
            --sipraka-primary-dark: #1D4ED8;
            --sipraka-bg: #F8FAFC;
            --sipraka-sidebar-w: 260px;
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
            border-right: 1px solid #E2E8F0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #E2E8F0;
        }
        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94A3B8;
            padding: 0.75rem 0.75rem 0.35rem;
        }
        .sidebar .nav-link {
            color: #475569;
            font-weight: 500;
            font-size: 0.92rem;
            border-radius: 0.5rem;
            padding: 0.62rem 0.85rem;
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #EFF6FF;
            color: var(--sipraka-primary);
        }
        .sidebar .nav-link.active {
            background-color: var(--sipraka-primary);
            color: #FFFFFF;
        }
        .main-wrapper {
            margin-left: var(--sipraka-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .content-body {
            padding: 1.5rem;
            flex: 1;
        }
        .card-clean {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .btn-primary {
            background-color: var(--sipraka-primary);
            border-color: var(--sipraka-primary);
        }
        .btn-primary:hover {
            background-color: var(--sipraka-primary-dark);
            border-color: var(--sipraka-primary-dark);
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="adminSidebar" class="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width:38px;height:38px;background:#2563EB;">
                    <i class="bi bi-geo-alt-fill fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold lh-1" style="font-size:1.1rem;color:#0F172A;">SIPRAKA</div>
                    <small id="sidebarRoleBadge" class="badge mt-1 bg-primary-subtle text-primary">Memuat Role...</small>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Menu Utama</div>
            <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="/admin/employees" class="nav-link {{ request()->is('admin/employees*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Data Karyawan
            </a>
            <a href="/admin/leaves" class="nav-link {{ request()->is('admin/leaves*') ? 'active' : '' }}">
                <i class="bi bi-calendar2-check-fill"></i> Persetujuan Izin / Cuti
            </a>
            <a href="/admin/reports" class="nav-link {{ request()->is('admin/reports*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Rekap &amp; Laporan
            </a>

            <!-- Menu Khusus Manager (Presensi Mandiri) -->
            <div class="manager-only d-none">
                <div class="sidebar-section-label">Presensi Pribadi</div>
                <a href="/employee/home" class="nav-link">
                    <i class="bi bi-camera-fill"></i> Presensi Mandiri
                </a>
            </div>

            <!-- Menu Khusus Admin -->
            <div class="admin-only d-none">
                <div class="sidebar-section-label">Konfigurasi Sistem</div>
                <a href="/admin/settings/location" class="nav-link {{ request()->is('admin/settings/location') ? 'active' : '' }}">
                    <i class="bi bi-geo-fill"></i> Lokasi &amp; Radius Kantor
                </a>
                <a href="/admin/settings/hours" class="nav-link {{ request()->is('admin/settings/hours') ? 'active' : '' }}">
                    <i class="bi bi-clock-fill"></i> Pengaturan Jam Kerja
                </a>
            </div>

            <div class="sidebar-section-label">Akun</div>
            <a href="/admin/profile" class="nav-link {{ request()->is('admin/profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Profil &amp; Notifikasi
            </a>
        </nav>

        <div class="p-3 border-top">
            <button type="button" id="btnLogout" class="btn btn-outline-danger w-100 btn-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h5>
                    <small class="text-muted" id="topbarSubtitle">@yield('page_subtitle', 'Sistem Informasi Presensi Karyawan')</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span id="headerRoleBadge" class="badge rounded-pill px-3 py-2 bg-primary">Panel</span>
                <a href="/admin/profile" class="text-decoration-none text-dark d-flex align-items-center gap-2">
                    <div id="topbarAvatar" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-semibold" style="width:36px;height:36px;font-size:0.85rem;">
                        U
                    </div>
                    <div class="d-none d-md-block lh-sm">
                        <div id="topbarUserName" class="fw-semibold" style="font-size:0.88rem;">Pengguna</div>
                        <small id="topbarUserEmail" class="text-muted" style="font-size:0.75rem;">-</small>
                    </div>
                </a>
            </div>
        </header>

        <main class="content-body">
            @yield('content')
        </main>
    </div>

    <!-- Modal Quick Login (Aktif otomatis jika token belum ada saat uji lokal) -->
    <div class="modal fade" id="quickLoginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock me-2"></i>Login Panel SIPRAKA</h5>
                </div>
                <form id="quickLoginForm">
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">Sesi Anda belum aktif. Silakan masuk sebagai <strong>Admin</strong> atau <strong>Manager</strong>.</p>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" id="qlEmail" class="form-control" required placeholder="admin@sipraka.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" id="qlPassword" class="form-control" required placeholder="password123">
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="fillDemo('admin@sipraka.com','password123')">
                                <i class="bi bi-person-gear me-1"></i>Demo Admin
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" onclick="fillDemo('manager@sipraka.com','password123')">
                                <i class="bi bi-person-badge me-1"></i>Demo Manager
                            </button>
                        </div>
                        <div id="qlError" class="alert alert-danger py-2 small d-none"></div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="submit" id="qlSubmitBtn" class="btn btn-primary w-100">Masuk ke Panel</button>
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

        function fillDemo(email, pass) {
            document.getElementById('qlEmail').value = email;
            document.getElementById('qlPassword').value = pass;
        }

        window.getSiprakaToken = () => localStorage.getItem('sipraka_token');
        window.getSiprakaRole  = () => localStorage.getItem('sipraka_role');

        window.escapeHtml = (str) => {
            if (str === null || str === undefined) return '-';
            return String(str).replace(/[&<>"']/g, m => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
            }[m]));
        };

        window.statusBadge = (status) => {
            const s = (status || '').toLowerCase();
            const map = {
                hadir: 'bg-success-subtle text-success border border-success-subtle',
                terlambat: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                izin: 'bg-info-subtle text-info-emphasis border border-info-subtle',
                sakit: 'bg-primary-subtle text-primary border border-primary-subtle',
                cuti: 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
                alfa: 'bg-danger-subtle text-danger border border-danger-subtle',
                menunggu: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                disetujui: 'bg-success-subtle text-success border border-success-subtle',
                ditolak: 'bg-danger-subtle text-danger border border-danger-subtle',
                admin: 'bg-danger-subtle text-danger',
                manager: 'bg-primary-subtle text-primary',
                karyawan: 'bg-secondary-subtle text-secondary'
            };
            const cls = map[s] || 'bg-light text-dark border';
            return `<span class="badge ${cls} text-capitalize">${escapeHtml(status || '-')}</span>`;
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
                throw new Error(json?.message || 'Sesi berakhir. Silakan login kembali.');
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
            const sidebarBadge = document.getElementById('sidebarRoleBadge');
            const headerBadge = document.getElementById('headerRoleBadge');

            if (role === 'admin') {
                sidebarBadge.textContent = 'Mode Administrator';
                sidebarBadge.className = 'badge mt-1 bg-danger-subtle text-danger';
                headerBadge.textContent = 'Panel Administrator';
                headerBadge.className = 'badge rounded-pill px-3 py-2 bg-primary';
                document.querySelectorAll('.admin-only').forEach(el => el.classList.remove('d-none'));
                document.querySelectorAll('.manager-only').forEach(el => el.classList.add('d-none'));
            } else if (role === 'manager') {
                sidebarBadge.textContent = 'Mode Manager';
                sidebarBadge.className = 'badge mt-1 bg-primary-subtle text-primary';
                headerBadge.textContent = 'Panel Manager';
                headerBadge.className = 'badge rounded-pill px-3 py-2 bg-info text-dark';
                document.querySelectorAll('.admin-only').forEach(el => el.classList.add('d-none'));
                document.querySelectorAll('.manager-only').forEach(el => el.classList.remove('d-none'));
            }
        }

        async function loadHeaderProfile() {
            try {
                const res = await window.siprakaFetch('/api/profile');
                const d = res?.data || {};
                const emp = d.employee || d;
                const name = emp.nama_lengkap || d.name || d.email || 'Pengguna';
                const email = d.email || d.user?.email || '-';
                document.getElementById('topbarUserName').textContent = name;
                document.getElementById('topbarUserEmail').textContent = email;
                document.getElementById('topbarAvatar').textContent = name.substring(0, 2).toUpperCase();
            } catch (e) {
                console.warn('Gagal memuat profil header:', e.message);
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
                        email: document.getElementById('qlEmail').value.trim(),
                        password: document.getElementById('qlPassword').value
                    })
                });
                const json = await resp.json();
                if (!resp.ok) throw new Error(json.message || 'Login gagal');
                const token = json.data?.token || json.token;
                const role = json.data?.user?.role || json.data?.role || json.role;
                if (!token || !role) throw new Error('Format respon login tidak valid.');
                if (role !== 'admin' && role !== 'manager') {
                    throw new Error('Akun Karyawan tidak memiliki akses ke Panel Admin/Manager.');
                }
                localStorage.setItem('sipraka_token', token);
                localStorage.setItem('sipraka_role', role);
                window.location.reload();
            } catch (err) {
                errBox.textContent = err.message;
                errBox.classList.remove('d-none');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Masuk ke Panel';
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
            try {
                await window.siprakaFetch('/api/auth/logout', { method: 'POST' });
            } catch (e) {}
            localStorage.removeItem('sipraka_token');
            localStorage.removeItem('sipraka_role');
            showQuickLoginModal();
        });

        document.addEventListener('DOMContentLoaded', () => {
            const token = window.getSiprakaToken();
            const role = window.getSiprakaRole();
            if (!token || !role) {
                showQuickLoginModal();
                return;
            }
            if (role === 'karyawan') {
                Swal.fire('Akses Ditolak', 'Halaman ini hanya untuk Administrator dan Manager.', 'warning')
                    .then(() => window.location.href = '/employee/home');
                return;
            }
            applyRoleUI();
            loadHeaderProfile();
            if (typeof window.initAdminPage === 'function') {
                window.initAdminPage();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>