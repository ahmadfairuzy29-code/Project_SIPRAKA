@extends('layouts.employee')

@section('title', 'Notifikasi')

@section('content')
<div class="d-flex align-items-center gap-2 mb-3">
    <a href="/employee/home" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h5 class="fw-bold mb-0">Notifikasi</h5>
        <small class="text-muted">Terbaru</small>
    </div>
</div>

<div id="empNotifList" class="d-flex flex-column gap-2">
    <div class="emp-card p-4 text-center text-muted small">Memuat notifikasi...</div>
</div>
@endsection

@push('scripts')
<script>
    async function loadEmpNotifications() {
        const box = document.getElementById('empNotifList');
        try {
            const res = await window.siprakaFetch('/api/notifications');
            const items = res?.data?.notifications || [];
            if (!items.length) {
                box.innerHTML = '<div class="emp-card p-4 text-center text-muted small">Belum ada notifikasi.</div>';
                return;
            }
            box.innerHTML = items.map(n => `
                <div class="emp-card p-3 small ${n.is_read ? 'opacity-75' : 'border-primary-subtle bg-primary-subtle bg-opacity-10'}" onclick="${!n.is_read ? `readNotif(${n.id})` : ''}" style="${!n.is_read ? 'cursor:pointer;' : ''}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="fw-bold">${escapeHtml(n.judul)}</div>
                        ${!n.is_read ? '<span class="badge bg-primary">Baru</span>' : ''}
                    </div>
                    <div class="text-muted mt-1">${escapeHtml(n.pesan)}</div>
                </div>
            `).join('');
        } catch (err) {
            box.innerHTML = `<div class="emp-card p-4 text-center text-danger small">${escapeHtml(err.message)}</div>`;
        }
    }

    async function readNotif(id) {
        try {
            await window.siprakaFetch(`/api/notifications/${id}/read`, { method: 'PUT' });
            loadEmpNotifications();
        } catch (e) {}
    }

    window.initEmployeePage = loadEmpNotifications;
</script>
@endpush