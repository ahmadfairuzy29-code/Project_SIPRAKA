@extends('layouts.admin')

@section('title', 'Profil & Notifikasi')
@section('page_title', 'Profil Akun & Notifikasi')
@section('page_subtitle', 'Kelola biodata pribadi, keamanan kata sandi, dan pemberitahuan sistem')

@section('content')
<div class="row g-4">
    <!-- Edit Profil -->
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-lines-fill text-primary me-2"></i>Biodata Pribadi</h6>
            <form id="profileForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="profNama" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" id="profEmail" class="form-control bg-light" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">NIP</label>
                        <input type="text" id="profNip" class="form-control bg-light" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. HP</label>
                    <input type="text" id="profNoHp" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea id="profAlamat" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Foto Profil (Opsional)</label>
                    <input type="file" id="profFoto" class="form-control form-control-sm" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>

    <!-- Ganti Password -->
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-key-fill text-primary me-2"></i>Ganti Kata Sandi</h6>
            <form id="passwordForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi Lama *</label>
                    <input type="password" id="oldPassword" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi Baru *</label>
                    <input type="password" id="newPassword" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru *</label>
                    <input type="password" id="confirmPassword" class="form-control" required minlength="6">
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>

    <!-- Daftar Notifikasi -->
    <div class="col-12">
        <div class="card-clean p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bell-fill text-primary me-2"></i>Notifikasi Terbaru</h6>
                <button class="btn btn-sm btn-light border" onclick="loadNotifications()">Refresh</button>
            </div>
            <div id="notifList" class="list-group list-group-flush small">
                <div class="text-center text-muted py-3">Memuat notifikasi...</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadProfileData() {
        try {
            const res = await window.siprakaFetch('/api/profile');
            const d = res?.data || {};
            const emp = d.employee || d;
            document.getElementById('profNama').value = emp.nama_lengkap || '';
            document.getElementById('profEmail').value = d.email || d.user?.email || '';
            document.getElementById('profNip').value = emp.nip || '-';
            document.getElementById('profNoHp').value = emp.no_hp || '';
            document.getElementById('profAlamat').value = emp.alamat || '';
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    async function loadNotifications() {
        const box = document.getElementById('notifList');
        try {
            const res = await window.siprakaFetch('/api/notifications');
            const items = Array.isArray(res?.data) ? res.data : (res?.data?.notifications || res?.data?.data || []);
            if (!items.length) {
                box.innerHTML = '<div class="text-center text-muted py-3">Belum ada notifikasi.</div>';
                return;
            }
            box.innerHTML = items.map(n => `
                <div class="list-group-item px-0 d-flex justify-content-between align-items-start ${n.is_read ? 'opacity-75' : ''}">
                    <div>
                        <div class="fw-semibold">${escapeHtml(n.judul)} ${!n.is_read ? '<span class="badge bg-primary ms-1">Baru</span>' : ''}</div>
                        <div class="text-muted">${escapeHtml(n.pesan)}</div>
                    </div>
                    ${!n.is_read ? `<button class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="markNotifRead(${n.id})">Tandai Dibaca</button>` : ''}
                </div>
            `).join('');
        } catch (err) {
            box.innerHTML = `<div class="text-center text-danger py-3">${escapeHtml(err.message)}</div>`;
        }
    }

    async function markNotifRead(id) {
        try {
            await window.siprakaFetch(`/api/notifications/${id}/read`, { method: 'PUT' });
            loadNotifications();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    document.getElementById('profileForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData();
        fd.append('nama_lengkap', document.getElementById('profNama').value.trim());
        fd.append('no_hp', document.getElementById('profNoHp').value.trim());
        fd.append('alamat', document.getElementById('profAlamat').value.trim());
        const file = document.getElementById('profFoto').files[0];
        if (file) fd.append('foto_profil', file);

        try {
            const res = await window.siprakaFetch('/api/profile/update', { method: 'POST', body: fd });
            Swal.fire('Berhasil', res.message || 'Profil berhasil diperbarui.', 'success');
            loadProfileData();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    });

    document.getElementById('passwordForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const newPass = document.getElementById('newPassword').value;
        const confPass = document.getElementById('confirmPassword').value;
        if (newPass !== confPass) {
            return Swal.fire('Tidak Cocok', 'Konfirmasi kata sandi baru tidak sama.', 'warning');
        }
        try {
            const res = await window.siprakaFetch('/api/auth/change-password', {
                method: 'PUT',
                body: JSON.stringify({
                    current_password: document.getElementById('oldPassword').value,
                    password: newPass,
                    password_confirmation: confPass
                })
            });
            document.getElementById('passwordForm').reset();
            Swal.fire('Berhasil', res.message || 'Kata sandi berhasil diganti.', 'success');
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    });

    window.initAdminPage = function() {
        loadProfileData();
        loadNotifications();
    };
</script>
@endpush