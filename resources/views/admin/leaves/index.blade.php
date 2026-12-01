@extends('layouts.admin')

@section('title', 'Persetujuan Izin & Cuti')
@section('page_title', 'Persetujuan Izin, Sakit & Cuti')
@section('page_subtitle', 'Verifikasi permohonan ketidakhadiran karyawan dan sinkronisasi otomatis ke presensi')

@section('content')
<div class="card-clean p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-primary filter-status-btn" data-status="">Semua</button>
            <button type="button" class="btn btn-outline-primary filter-status-btn" data-status="menunggu">Menunggu</button>
            <button type="button" class="btn btn-outline-primary filter-status-btn" data-status="disetujui">Disetujui</button>
            <button type="button" class="btn btn-outline-primary filter-status-btn" data-status="ditolak">Ditolak</button>
        </div>
        <button class="btn btn-sm btn-light border" onclick="loadLeaves()">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Karyawan</th>
                    <th>Jenis</th>
                    <th>Rentang Tanggal</th>
                    <th>Alasan &amp; Lampiran</th>
                    <th>Status</th>
                    <th>Catatan / Pemroses</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="leavesTableBody">
                <tr><td colspan="7" class="text-center text-muted py-4">Memuat pengajuan izin...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Proses Keputusan Izin -->
<div class="modal fade" id="decideModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Proses Pengajuan Izin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="decideLeaveId">
                <div class="p-3 bg-light rounded-3 small mb-3" id="decideSummary"></div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Manager / Admin</label>
                    <textarea id="catatanAdmin" class="form-control" rows="3" placeholder="Tuliskan catatan persetujuan atau alasan penolakan..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-danger" onclick="submitDecision('ditolak')">
                    <i class="bi bi-x-circle me-1"></i>Tolak
                </button>
                <button type="button" class="btn btn-success" onclick="submitDecision('disetujui')">
                    <i class="bi bi-check-circle me-1"></i>Setujui &amp; Sinkron Presensi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let allLeaves = [];
    let activeStatusFilter = '';

    async function loadLeaves() {
        try {
            const res = await window.siprakaFetch('/api/admin/leaves');
            allLeaves = Array.isArray(res?.data) ? res.data : (res?.data?.data || res?.data?.leaves || []);
            renderLeaves();
        } catch (err) {
            document.getElementById('leavesTableBody').innerHTML =
                `<tr><td colspan="7" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    function renderLeaves() {
        const list = activeStatusFilter ? allLeaves.filter(l => l.status === activeStatusFilter) : allLeaves;
        const tbody = document.getElementById('leavesTableBody');
        if (!list.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pengajuan.</td></tr>';
            return;
        }
        tbody.innerHTML = list.map(lv => {
            const emp = lv.employee || {};
            const approver = lv.approver?.employee?.nama_lengkap || lv.approver?.email || (lv.approved_by ? `User #${lv.approved_by}` : '-');
            const lampiranUrl = lv.file_lampiran
                ? (lv.file_lampiran.startsWith('http') ? lv.file_lampiran : `/storage/${lv.file_lampiran.replace(/^\/?storage\//, '')}`)
                : null;
            return `<tr>
                <td>
                    <div class="fw-semibold">${escapeHtml(emp.nama_lengkap || lv.nama_lengkap || '-')}</div>
                    <small class="text-muted">${escapeHtml(emp.divisi || '-')}</small>
                </td>
                <td>${statusBadge(lv.jenis)}</td>
                <td class="text-nowrap">${escapeHtml(lv.tanggal_mulai)} <br><small class="text-muted">s.d. ${escapeHtml(lv.tanggal_selesai)}</small></td>
                <td>
                    <div>${escapeHtml(lv.alasan)}</div>
                    ${lampiranUrl ? `<a href="${lampiranUrl}" target="_blank" class="badge bg-light text-primary border text-decoration-none mt-1"><i class="bi bi-paperclip me-1"></i>Lihat Lampiran</a>` : ''}
                </td>
                <td>${statusBadge(lv.status)}</td>
                <td>
                    <div class="small">${escapeHtml(lv.catatan_admin || '-')}</div>
                    <small class="text-muted">Oleh: ${escapeHtml(approver)}</small>
                </td>
                <td class="text-end">
                    ${lv.status === 'menunggu'
                        ? `<button class="btn btn-sm btn-primary" onclick="openDecideModal(${lv.id})">Proses</button>`
                        : '<span class="text-muted small">Selesai</span>'}
                </td>
            </tr>`;
        }).join('');
    }

    function openDecideModal(id) {
        const lv = allLeaves.find(l => l.id === id);
        if (!lv) return;
        document.getElementById('decideLeaveId').value = lv.id;
        document.getElementById('catatanAdmin').value = lv.catatan_admin || '';
        document.getElementById('decideSummary').innerHTML = `
            <div><strong>${escapeHtml(lv.employee?.nama_lengkap || '-')}</strong> (${escapeHtml(lv.jenis)})</div>
            <div class="text-muted">${escapeHtml(lv.tanggal_mulai)} s.d. ${escapeHtml(lv.tanggal_selesai)}</div>
            <div class="mt-1">${escapeHtml(lv.alasan)}</div>
        `;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('decideModal')).show();
    }

    async function submitDecision(status) {
        const id = document.getElementById('decideLeaveId').value;
        const catatan_admin = document.getElementById('catatanAdmin').value.trim();
        try {
            const res = await window.siprakaFetch(`/api/admin/leaves/${id}/status`, {
                method: 'PUT',
                body: JSON.stringify({ status, catatan_admin })
            });
            bootstrap.Modal.getInstance(document.getElementById('decideModal')).hide();
            Swal.fire('Berhasil', res.message || `Pengajuan berhasil ${status}.`, 'success');
            loadLeaves();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    document.querySelectorAll('.filter-status-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-status-btn').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
            activeStatusFilter = btn.dataset.status;
            renderLeaves();
        });
    });

    window.initAdminPage = loadLeaves;
</script>
@endpush