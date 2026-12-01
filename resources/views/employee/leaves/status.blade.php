@extends('layouts.employee')

@section('title', 'Status Pengajuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Status Pengajuan</h5>
        <small class="text-muted">Pantau pengajuan izin, sakit, dan cuti</small>
    </div>
    <a href="/employee/leaves" class="btn btn-primary btn-sm">+ Ajukan</a>
</div>

<div id="myLeavesList" class="d-flex flex-column gap-2">
    <div class="emp-card p-4 text-center text-muted small">Memuat status pengajuan...</div>
</div>
@endsection

@push('scripts')
<script>
    window.initEmployeePage = async function() {
        const box = document.getElementById('myLeavesList');
        try {
            const res = await window.siprakaFetch('/api/leaves/my-requests');
            const items = Array.isArray(res?.data) ? res.data : [];
            if (!items.length) {
                box.innerHTML = '<div class="emp-card p-4 text-center text-muted small">Belum ada riwayat pengajuan izin/cuti.</div>';
                return;
            }
            box.innerHTML = items.map(lv => `
                <div class="emp-card p-3 small">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="fw-bold text-capitalize">${escapeHtml(lv.jenis)} · ${formatDateID(lv.tanggal_mulai)} ${lv.tanggal_mulai !== lv.tanggal_selesai ? 's.d. ' + formatDateID(lv.tanggal_selesai) : ''}</div>
                            <div class="text-muted mt-1">${escapeHtml(lv.alasan)}</div>
                        </div>
                        ${statusBadge(lv.status)}
                    </div>
                    ${lv.file_lampiran ? `<a href="${lv.file_lampiran}" target="_blank" class="badge bg-light text-primary border text-decoration-none mt-1"><i class="bi bi-paperclip me-1"></i>Lampiran</a>` : ''}
                    ${lv.catatan_admin ? `<div class="mt-2 p-2 rounded bg-light text-muted" style="font-size:0.78rem;"><strong>Catatan (${escapeHtml(lv.diproses_oleh || 'Approver')}):</strong> ${escapeHtml(lv.catatan_admin)}</div>` : ''}
                </div>
            `).join('');
        } catch (err) {
            box.innerHTML = `<div class="emp-card p-4 text-center text-danger small">${escapeHtml(err.message)}</div>`;
        }
    };
</script>
@endpush