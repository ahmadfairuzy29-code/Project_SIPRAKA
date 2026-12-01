@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Kehadiran')
@section('page_subtitle', 'Ringkasan statistik kehadiran karyawan hari ini')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><span id="liveDate">-</span></span>
        <span class="ms-3 fw-semibold text-primary small"><i class="bi bi-clock me-1"></i><span id="liveClock">--:--:--</span></span>
    </div>
    <button class="btn btn-sm btn-outline-primary" onclick="loadDashboard()">
        <i class="bi bi-arrow-clockwise me-1"></i>Refresh Data
    </button>
</div>

<!-- 4 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Hadir Hari Ini</div>
                    <h2 class="fw-bold mb-0 mt-1 text-success" id="statHadir">0</h2>
                </div>
                <div class="rounded-3 p-2 bg-success-subtle text-success"><i class="bi bi-check-circle-fill fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Terlambat</div>
                    <h2 class="fw-bold mb-0 mt-1 text-warning" id="statTerlambat">0</h2>
                </div>
                <div class="rounded-3 p-2 bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle-fill fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Izin / Sakit / Cuti</div>
                    <h2 class="fw-bold mb-0 mt-1 text-primary" id="statIzin">0</h2>
                </div>
                <div class="rounded-3 p-2 bg-primary-subtle text-primary"><i class="bi bi-file-earmark-medical-fill fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-clean p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Alfa / Belum Absen</div>
                    <h2 class="fw-bold mb-0 mt-1 text-danger" id="statAlfa">0</h2>
                </div>
                <div class="rounded-3 p-2 bg-danger-subtle text-danger"><i class="bi bi-x-circle-fill fs-4"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Aktivitas Presensi Terbaru -->
    <div class="col-lg-8">
        <div class="card-clean p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Aktivitas Presensi Terbaru Hari Ini</h6>
                <a href="/admin/reports" class="btn btn-sm btn-light border">Lihat Rekap</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Karyawan</th>
                            <th>Divisi</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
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

    <!-- Pengajuan Izin Menunggu -->
    <div class="col-lg-4">
        <div class="card-clean p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Izin Menunggu Persetujuan</h6>
                <a href="/admin/leaves" class="btn btn-sm btn-primary">Kelola</a>
            </div>
            <div id="pendingLeavesList" class="d-flex flex-column gap-2">
                <div class="text-center text-muted small py-4">Memuat data...</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('liveDate').textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
        document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID');
    }
    setInterval(updateClock, 1000);
    updateClock();

    async function loadDashboard() {
        try {
            const res = await window.siprakaFetch('/api/admin/dashboard');
            const d = res?.data || {};
            const summary = d.summary || d.statistik || d;

            document.getElementById('statHadir').textContent = summary.hadir ?? summary.total_hadir ?? 0;
            document.getElementById('statTerlambat').textContent = summary.terlambat ?? summary.total_terlambat ?? 0;
            document.getElementById('statIzin').textContent = summary.izin ?? summary.izin_sakit_cuti ?? summary.total_izin ?? 0;
            document.getElementById('statAlfa').textContent = summary.alfa ?? summary.belum_absen ?? summary.total_alfa ?? 0;

            const recent = d.recent_attendances || d.aktivitas_terbaru || d.attendances || [];
            const tbody = document.getElementById('recentAttendancesBody');
            if (!recent.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas presensi hari ini.</td></tr>';
            } else {
                tbody.innerHTML = recent.map(row => {
                    const emp = row.employee || {};
                    return `<tr>
                        <td>
                            <div class="fw-semibold">${escapeHtml(emp.nama_lengkap || row.nama_lengkap || '-')}</div>
                            <small class="text-muted">${escapeHtml(emp.nip || row.nip || '-')}</small>
                        </td>
                        <td>${escapeHtml(emp.divisi || row.divisi || '-')}</td>
                        <td>${escapeHtml(row.jam_masuk || '-')}</td>
                        <td>${escapeHtml(row.jam_pulang || '-')}</td>
                        <td>${statusBadge(row.status)}</td>
                    </tr>`;
                }).join('');
            }

            const leaves = d.pending_leaves || d.izin_menunggu || [];
            const leaveBox = document.getElementById('pendingLeavesList');
            if (!leaves.length) {
                leaveBox.innerHTML = '<div class="text-center text-muted small py-4"><i class="bi bi-check2-all fs-4 d-block mb-1 text-success"></i>Tidak ada pengajuan menunggu.</div>';
            } else {
                leaveBox.innerHTML = leaves.slice(0, 5).map(lv => {
                    const emp = lv.employee || {};
                    return `<div class="p-2 border rounded-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="small">${escapeHtml(emp.nama_lengkap || lv.nama_lengkap || '-')}</strong>
                            ${statusBadge(lv.jenis)}
                        </div>
                        <div class="text-muted" style="font-size:0.78rem;">${escapeHtml(lv.tanggal_mulai)} s.d. ${escapeHtml(lv.tanggal_selesai)}</div>
                        <div class="text-truncate small mt-1">${escapeHtml(lv.alasan)}</div>
                    </div>`;
                }).join('');
            }
        } catch (err) {
            document.getElementById('recentAttendancesBody').innerHTML =
                `<tr><td colspan="5" class="text-center text-danger py-4"><i class="bi bi-info-circle me-1"></i>${escapeHtml(err.message)}</td></tr>`;
            document.getElementById('pendingLeavesList').innerHTML =
                `<div class="text-center text-muted small py-3">Endpoint <code>/api/admin/dashboard</code> belum merespons.</div>`;
        }
    }

    window.initAdminPage = loadDashboard;
</script>
@endpush