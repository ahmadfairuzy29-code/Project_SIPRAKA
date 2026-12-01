@extends('layouts.admin')

@section('title', 'Persetujuan Izin / Cuti')
@section('page_title', 'Persetujuan Izin / Cuti')
@section('page_subtitle', 'Memuat pengajuan...')

@section('content')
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

<div id="leavesContainer" class="d-flex flex-column gap-3">
    <div class="card-clean p-4 text-center text-muted small">Memuat pengajuan izin...</div>
</div>

<!-- Modal Konfirmasi Setujui / Tolak -->
<div class="modal fade" id="decideModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="decideModalTitle">Konfirmasi Keputusan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="decideLeaveId">
                <input type="hidden" id="decideTargetStatus">
                <div class="p-3 bg-light rounded-3 small mb-3" id="decideSummary"></div>
                <div>
                    <label class="form-label small fw-semibold">Catatan (Opsional)</label>
                    <textarea id="catatanAdmin" class="form-control" rows="3" placeholder="Tuliskan catatan persetujuan atau alasan penolakan..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light rounded-bottom-4">
                <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnConfirmDecision" class="btn btn-primary btn-sm" onclick="submitDecision()">Simpan Keputusan</button>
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
            allLeaves = Array.isArray(res?.data) ? res.data : [];
            const pendingCount = allLeaves.filter(l => l.status === 'menunggu').length;
            document.getElementById('pageHeadingSubtitle').textContent = `${pendingCount} pengajuan menunggu persetujuan`;
            renderLeaves();
        } catch (err) {
            document.getElementById('leavesContainer').innerHTML =
                `<div class="card-clean p-4 text-center text-danger small">${escapeHtml(err.message)}</div>`;
        }
    }

    function renderLeaves() {
        const list = activeStatusFilter ? allLeaves.filter(l => l.status === activeStatusFilter) : allLeaves;
        const container = document.getElementById('leavesContainer');
        const myRole = window.getSiprakaRole();
        const myUserId = window.currentSiprakaUser?.id;

        if (!list.length) {
            container.innerHTML = '<div class="card-clean p-5 text-center text-muted small">Tidak ada pengajuan izin pada filter ini.</div>';
            return;
        }

        container.innerHTML = list.map(lv => {
            const emp = lv.employee || {};
            const applicantRole = emp.user?.role || 'karyawan';
            const isOwnRequest = myUserId && emp.user_id === myUserId;
            const restrictedToAdmin = applicantRole === 'manager' && myRole !== 'admin';
            const approverName = lv.approver?.employee?.nama_lengkap || lv.approver?.email || null;

            let actionHtml = '';
            if (lv.status === 'menunggu') {
                if (isOwnRequest || restrictedToAdmin) {
                    actionHtml = `<span class="badge bg-light text-muted border">Diproses Administrator</span>`;
                } else {
                    actionHtml = `
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-success fw-medium" onclick="openDecideModal(${lv.id}, 'disetujui')">Setujui</button>
                            <button class="btn btn-sm btn-outline-danger fw-medium" onclick="openDecideModal(${lv.id}, 'ditolak')">Tolak</button>
                        </div>
                    `;
                }
            } else {
                actionHtml = `<small class="text-muted">Oleh: ${escapeHtml(approverName || '-')}</small>`;
            }

            return `<div class="card-clean p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="fw-bold">${escapeHtml(emp.nama_lengkap)}</span>
                            <span class="text-muted small">·</span>
                            ${statusBadge(lv.jenis)}
                            ${applicantRole === 'manager' ? statusBadge('manager') : ''}
                        </div>
                        <div class="text-muted small mb-1">
                            <i class="bi bi-calendar3 me-1"></i>${formatDateID(lv.tanggal_mulai)} s.d. ${formatDateID(lv.tanggal_selesai)}
                            · ${escapeHtml(emp.divisi)}
                        </div>
                        <div class="small text-dark">${escapeHtml(lv.alasan)}</div>
                        ${lv.file_lampiran_url ? `<a href="${lv.file_lampiran_url}" target="_blank" class="badge bg-primary-subtle text-primary text-decoration-none mt-2"><i class="bi bi-paperclip me-1"></i>Lihat Lampiran Bukti</a>` : ''}
                        ${lv.catatan_admin ? `<div class="small text-muted mt-2 fst-italic">Catatan: ${escapeHtml(lv.catatan_admin)}</div>` : ''}
                    </div>
                    <div class="d-flex flex-column align-items-md-end gap-2">
                        ${statusBadge(lv.status)}
                        ${actionHtml}
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    function openDecideModal(id, targetStatus) {
        const lv = allLeaves.find(l => l.id === id);
        if (!lv) return;
        document.getElementById('decideLeaveId').value = lv.id;
        document.getElementById('decideTargetStatus').value = targetStatus;
        document.getElementById('catatanAdmin').value = '';
        const isApprove = targetStatus === 'disetujui';
        document.getElementById('decideModalTitle').textContent = isApprove ? 'Setujui Pengajuan Izin' : 'Tolak Pengajuan Izin';
        const btn = document.getElementById('btnConfirmDecision');
        btn.className = isApprove ? 'btn btn-success btn-sm' : 'btn btn-danger btn-sm';
        btn.textContent = isApprove ? 'Setujui & Sinkron Presensi' : 'Tolak Pengajuan';
        document.getElementById('decideSummary').innerHTML = `
            <div class="fw-semibold">${escapeHtml(lv.employee?.nama_lengkap)} (${escapeHtml(lv.jenis)})</div>
            <div class="text-muted">${formatDateID(lv.tanggal_mulai)} s.d. ${formatDateID(lv.tanggal_selesai)}</div>
            <div class="mt-1">${escapeHtml(lv.alasan)}</div>
        `;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('decideModal')).show();
    }

    async function submitDecision() {
        const id = document.getElementById('decideLeaveId').value;
        const status = document.getElementById('decideTargetStatus').value;
        const catatan_admin = document.getElementById('catatanAdmin').value.trim();
        const btn = document.getElementById('btnConfirmDecision');
        btn.disabled = true;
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
        } finally {
            btn.disabled = false;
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