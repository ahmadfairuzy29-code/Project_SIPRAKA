@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan kehadiran hari ini')

@section('page_actions')
<a href="/admin/employees?create=1" class="btn btn-primary btn-sm admin-only d-none fw-medium">
    <i class="bi bi-plus-lg me-1"></i>Tambah Akun
</a>
@endsection

@section('content')
<!-- 4 Kartu Statistik Sesuai Figma -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card-clean p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-1" style="color:#16A34A;" id="statHadir">0</h2>
                    <div class="text-muted small fw-medium">Hadir</div>
                </div>
                <span class="rounded-3 p-2" style="background:#DCFCE7;color:#16A34A;"><i class="bi bi-check-circle fs-5"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-clean p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-1" style="color:#D97706;" id="statTerlambat">0</h2>
                    <div class="text-muted small fw-medium">Terlambat</div>
                </div>
                <span class="rounded-3 p-2" style="background:#FEF3C7;color:#D97706;"><i class="bi bi-clock-history fs-5"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-clean p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-1" style="color:#2563EB;" id="statIzin">0</h2>
                    <div class="text-muted small fw-medium">Izin, Sakit, Cuti</div>
                </div>
                <span class="rounded-3 p-2" style="background:#DBEAFE;color:#2563EB;"><i class="bi bi-file-earmark-text fs-5"></i></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-clean p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-1" style="color:#DC2626;" id="statAlfa">0</h2>
                    <div class="text-muted small fw-medium">Alfa</div>
                </div>
                <span class="rounded-3 p-2" style="background:#FEE2E2;color:#DC2626;"><i class="bi bi-x-circle fs-5"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Aktivitas Absensi Hari Ini -->
    <div class="col-lg-8">
        <div class="card-clean p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" id="activityTitle">Aktivitas Absensi Hari Ini</h6>
                <a href="/admin/recap" class="btn btn-sm btn-light border">Lihat Rekap</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentAttendancesBody">
                        <tr><td colspan="5" class="text-center text-muted py-4">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel Samping Kanan (Pengaturan Aktif untuk Admin / Menunggu Persetujuan untuk Manager & Admin) -->
    <div class="col-lg-4 d-flex flex-column gap-3">
        <!-- Kartu Pengaturan Aktif (Admin) -->
        <div class="card-clean p-4 admin-only d-none">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Pengaturan Aktif</h6>
                <a href="/admin/settings/location" class="small text-decoration-none fw-medium">Ubah</a>
            </div>
            <div class="p-3 rounded-3 bg-light small" id="activeSettingBox">
                Memuat konfigurasi kantor...
            </div>
        </div>

        <!-- Kartu Menunggu Persetujuan (Figma Manager & Admin) -->
        <div class="card-clean p-4 flex-fill">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Menunggu Persetujuan</h6>
                <span class="pill-badge pill-menunggu" id="pendingLeavesBadge">0</span>
            </div>
            <p class="text-muted small mb-3" id="pendingLeavesSubtitle">0 pengajuan izin, sakit, dan cuti</p>
            <div id="pendingLeavesList" class="d-flex flex-column gap-2 mb-3"></div>
            <a href="/admin/leaves" class="btn btn-primary btn-sm w-100 fw-medium">Tinjau Pengajuan</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadDashboard() {
        const isManager = window.getSiprakaRole() === 'manager';
        if (isManager) {
            document.getElementById('activityTitle').textContent = 'Kehadiran Karyawan Hari Ini';
        }

        try {
            const res = await window.siprakaFetch('/api/admin/dashboard');
            const d = res?.data || {};
            const st = d.statistik || {};

            document.getElementById('statHadir').textContent = st.hadir ?? 0;
            document.getElementById('statTerlambat').textContent = st.terlambat ?? 0;
            document.getElementById('statIzin').textContent = st.izin ?? 0;
            document.getElementById('statAlfa').textContent = st.alfa ?? 0;
            const totalWajib = d.total_karyawan ?? 0;
            const belumAbsen = st.belum_absen ?? 0;
            document.getElementById('pageHeadingSubtitle').textContent = 'Ringkasan kehadiran hari ini · Belum absen: ' + belumAbsen + ' dari ' + totalWajib;

            const s = d.office_setting;
            if (s) {
                document.getElementById('activeSettingBox').innerHTML = `
                    <div class="fw-semibold text-dark mb-1">${escapeHtml(s.nama_kantor)}</div>
                    <div class="text-muted">Radius <strong>${escapeHtml(s.radius_meter)} m</strong></div>
                    <div class="text-muted">Masuk <strong>${formatTimeShort(s.jam_masuk)}</strong> · Batas <strong>${formatTimeShort(s.batas_terlambat)}</strong> · Pulang <strong>${formatTimeShort(s.jam_pulang)}</strong></div>
                `;
            }

            const recent = d.recent_attendances || [];
            const tbody = document.getElementById('recentAttendancesBody');
            if (!recent.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas presensi hari ini.</td></tr>';
            } else {
                tbody.innerHTML = recent.map(row => {
                    const emp = row.employee || {};
                    return `<tr>
                        <td class="fw-semibold">${escapeHtml(emp.nama_lengkap)}</td>
                        <td class="text-muted">${escapeHtml(emp.divisi)}</td>
                        <td>${formatTimeShort(row.jam_masuk)}</td>
                        <td>${formatTimeShort(row.jam_pulang)}</td>
                        <td>${statusBadge(row.status)}</td>
                    </tr>`;
                }).join('');
            }

            const pendingCount = d.pending_leaves_count ?? 0;
            document.getElementById('pendingLeavesBadge').textContent = pendingCount;
            document.getElementById('pendingLeavesSubtitle').textContent = `${pendingCount} pengajuan izin, sakit, dan cuti`;

            const leaves = d.pending_leaves || [];
            const leaveBox = document.getElementById('pendingLeavesList');
            if (!leaves.length) {
                leaveBox.innerHTML = '<div class="text-muted small text-center py-2">Semua pengajuan sudah diproses.</div>';
            } else {
                leaveBox.innerHTML = leaves.slice(0, 3).map(lv => `
                    <div class="p-3 border rounded-3 bg-light small">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">${escapeHtml(lv.employee?.nama_lengkap)}</span>
                            ${statusBadge(lv.jenis)}
                        </div>
                        <div class="text-muted mt-1" style="font-size:0.75rem;">${formatDateID(lv.tanggal_mulai)} s.d. ${formatDateID(lv.tanggal_selesai)}</div>
                    </div>
                `).join('');
            }
        } catch (err) {
            document.getElementById('recentAttendancesBody').innerHTML =
                `<tr><td colspan="5" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    window.initAdminPage = loadDashboard;
</script>
@endpush