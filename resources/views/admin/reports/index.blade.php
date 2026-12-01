@extends('layouts.admin')

@section('title', 'Rekap & Laporan')
@section('page_title', 'Rekapitulasi Presensi & Ekspor Laporan')
@section('page_subtitle', 'Filter rekap harian, mingguan, bulanan serta unduh PDF dan Excel (.xlsx)')

@section('content')
<div class="card-clean p-3 mb-4">
    <form id="filterReportForm" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Periode</label>
            <select id="repPeriode" class="form-select form-select-sm">
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan" selected>Bulanan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tanggal (Harian/Mingguan)</label>
            <input type="date" id="repTanggal" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Bulan</label>
            <select id="repBulan" class="form-select form-select-sm"></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tahun</label>
            <input type="number" id="repTahun" class="form-control form-control-sm" min="2020" max="2035">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Divisi</label>
            <input type="text" id="repDivisi" class="form-control form-control-sm" placeholder="Semua divisi">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="card-clean p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0">Hasil Rekapitulasi Presensi</h6>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-danger btn-sm" onclick="exportFile('pdf')">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Unduh PDF
            </button>
            <button type="button" class="btn btn-success btn-sm" onclick="exportFile('excel')">
                <i class="bi bi-file-earmark-excel-fill me-1"></i>Unduh Excel (.xlsx)
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>NIP</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="reportsTableBody">
                <tr><td colspan="7" class="text-center text-muted py-4">Memuat rekap presensi...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const now = new Date();

    document.getElementById('repBulan').innerHTML = monthNames.map((m, idx) =>
        `<option value="${idx + 1}" ${(idx === now.getMonth()) ? 'selected' : ''}>${m}</option>`
    ).join('');
    document.getElementById('repTahun').value = now.getFullYear();
    document.getElementById('repTanggal').value = now.toISOString().split('T')[0];

    function buildQueryString() {
        const params = new URLSearchParams();
        params.set('periode', document.getElementById('repPeriode').value);
        params.set('tanggal', document.getElementById('repTanggal').value);
        params.set('bulan', document.getElementById('repBulan').value);
        params.set('tahun', document.getElementById('repTahun').value);
        const div = document.getElementById('repDivisi').value.trim();
        if (div) params.set('divisi', div);
        return params.toString();
    }

    async function loadReports() {
        const tbody = document.getElementById('reportsTableBody');
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Memuat data...</td></tr>';
        try {
            const res = await window.siprakaFetch(`/api/admin/reports?${buildQueryString()}`);
            const rows = Array.isArray(res?.data) ? res.data : (res?.data?.attendances || res?.data?.records || res?.data?.data || []);
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data presensi pada periode ini.</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(r => {
                const emp = r.employee || {};
                return `<tr>
                    <td>${escapeHtml(r.tanggal)}</td>
                    <td>${escapeHtml(emp.nip || r.nip || '-')}</td>
                    <td class="fw-semibold">${escapeHtml(emp.nama_lengkap || r.nama_lengkap || '-')}</td>
                    <td>${escapeHtml(emp.divisi || r.divisi || '-')}</td>
                    <td>${escapeHtml(r.jam_masuk || '-')}</td>
                    <td>${escapeHtml(r.jam_pulang || '-')}</td>
                    <td>${statusBadge(r.status)}</td>
                </tr>`;
            }).join('');
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    async function exportFile(type) {
        const ext = type === 'pdf' ? 'pdf' : 'xlsx';
        const url = `/api/admin/reports/export/${type}?${buildQueryString()}`;
        try {
            Swal.fire({ title: `Menyiapkan file ${ext.toUpperCase()}...`, didOpen: () => Swal.showLoading(), allowOutsideClick: false });
            await window.siprakaDownload(url, `rekap-presensi-sipraka.${ext}`);
            Swal.close();
        } catch (err) {
            Swal.fire('Gagal Ekspor', err.message, 'error');
        }
    }

    document.getElementById('filterReportForm').addEventListener('submit', (e) => {
        e.preventDefault();
        loadReports();
    });

    window.initAdminPage = loadReports;
</script>
@endpush