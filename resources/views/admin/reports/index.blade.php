@extends('layouts.admin')

@section('title', 'Laporan & Export')
@section('page_title', 'Laporan & Export')
@section('page_subtitle', 'Unduh rekap kehadiran dalam format PDF atau Excel')

@section('content')
<div class="card-clean p-4 mb-4">
    <h6 class="fw-bold mb-3">Filter Laporan</h6>
    <form id="filterReportForm" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" id="tanggalMulai" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Tanggal Selesai</label>
            <input type="date" id="tanggalSelesai" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Divisi</label>
            <select id="repDivisi" class="form-select">
                <option value="">Semua Divisi</option>
            </select>
        </div>
        <div class="col-12 d-flex flex-wrap gap-2 pt-1">
            <button type="submit" class="btn btn-light border fw-medium">
                <i class="bi bi-eye me-1"></i>Tampilkan Pratinjau
            </button>
            <button type="button" class="btn btn-primary fw-medium" onclick="exportFile('pdf')">
                <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
            </button>
            <button type="button" class="btn btn-success fw-medium" onclick="exportFile('excel')">
                <i class="bi bi-file-earmark-excel me-1"></i>Unduh Excel
            </button>
        </div>
    </form>
</div>

<div class="card-clean p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pratinjau Data</h6>
        <small class="text-muted" id="previewMeta">-</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Divisi</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="reportsTableBody">
                <tr><td colspan="6" class="text-center text-muted py-4">Memuat pratinjau data...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const now = new Date();
    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
    const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);

    function toIsoDate(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    document.getElementById('tanggalMulai').value = toIsoDate(firstDay);
    document.getElementById('tanggalSelesai').value = toIsoDate(lastDay);

    function validateDateRange() { const s = document.getElementById('tanggalMulai').value; const e = document.getElementById('tanggalSelesai').value; if (s && e && e < s) { Swal.fire('Rentang Tidak Valid', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.', 'warning'); return false; } return true; }
    function buildQueryString() {
        const params = new URLSearchParams();
        params.set('tanggal_mulai', document.getElementById('tanggalMulai').value);
        params.set('tanggal_selesai', document.getElementById('tanggalSelesai').value);
        const div = document.getElementById('repDivisi').value;
        if (div) params.set('divisi', div);
        return params.toString();
    }

    async function loadDivisions() {
        try {
            const res = await window.siprakaFetch('/api/admin/employees');
            const divs = [...new Set((res?.data || []).map(e => e.divisi).filter(Boolean))].sort();
            document.getElementById('repDivisi').innerHTML = '<option value="">Semua Divisi</option>' +
                divs.map(d => `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`).join('');
        } catch (e) {}
    }

    async function loadReports() {
        if (!validateDateRange()) return;
        const tbody = document.getElementById('reportsTableBody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Memuat data...</td></tr>';
        try {
            const res = await window.siprakaFetch(`/api/admin/reports?${buildQueryString()}`);
            const d = res?.data || {};
            const rows = d.records || [];
            document.getElementById('previewMeta').textContent = `${d.periode_label || ''} · ${rows.length} baris`;
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data presensi pada rentang tanggal ini.</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(r => `<tr>
                <td>${formatDateID(r.tanggal)}</td>
                <td class="fw-semibold">${escapeHtml(r.employee?.nama_lengkap)}</td>
                <td class="text-muted">${escapeHtml(r.employee?.divisi)}</td>
                <td>${formatTimeShort(r.jam_masuk)}</td>
                <td>${formatTimeShort(r.jam_pulang)}</td>
                <td>${statusBadge(r.status)}</td>
            </tr>`).join('');
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    async function exportFile(type) {
        if (!validateDateRange()) return;
        const ext = type === 'pdf' ? 'pdf' : 'xlsx';
        const url = `/api/admin/reports/export/${type}?${buildQueryString()}`;
        try {
            Swal.fire({ title: `Menyiapkan file ${ext.toUpperCase()}...`, didOpen: () => Swal.showLoading(), allowOutsideClick: false });
            await window.siprakaDownload(url, `laporan-presensi-sipraka.${ext}`);
            Swal.close();
        } catch (err) {
            Swal.fire('Gagal Ekspor', err.message, 'error');
        }
    }

    document.getElementById('filterReportForm').addEventListener('submit', (e) => {
        e.preventDefault();
        loadReports();
    });

    window.initAdminPage = async function() {
        await loadDivisions();
        loadReports();
    };
</script>
@endpush