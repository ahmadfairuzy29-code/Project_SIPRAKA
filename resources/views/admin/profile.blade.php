@extends('layouts.admin')

@section('title', 'Profil Akun')
@section('page_title', 'Profil Akun')
@section('page_subtitle', 'Informasi akun dan keamanan')

@section('content')
<div class="row g-4">
    <!-- Ringkasan Profil (Gaya Figma) -->
    <div class="col-12">
        <div class="card-clean p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <img id="profAvatarImg" src="" alt="Foto" class="rounded-circle object-fit-cover d-none" style="width:68px;height:68px;">
                <div id="profAvatarInit" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width:68px;height:68px;">AD</div>
                <div>
                    <h5 id="profHeaderName" class="fw-bold mb-1">Memuat...</h5>
                    <div class="text-muted small mb-1" id="profHeaderEmail">-</div>
                    <div id="profHeaderRole"></div>
                </div>
            </div>
            <div class="small text-md-end text-muted">
                <div>NIP: <strong class="text-dark" id="profHeaderNip">-</strong></div>
                <div><span id="profHeaderJabatan">-</span> · <span id="profHeaderDivisi">-</span></div>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil -->
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3">Edit Biodata</h6>
            <form id="profileForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="profNama" class="form-control" required>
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
                    <label class="form-label small fw-semibold">Ubah Foto Profil (Opsional)</label>
                    <input type="file" id="profFoto" class="form-control form-control-sm" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary btn-sm fw-medium">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- Form Ganti Password -->
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3">Keamanan &amp; Ganti Password</h6>
            <form id="passwordForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Lama *</label>
                    <input type="password" id="oldPassword" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru *</label>
                    <input type="password" id="newPassword" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru *</label>
                    <input type="password" id="confirmPassword" class="form-control" required minlength="6">
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm fw-medium">Simpan Password</button>
            </form>
        </div>
    </div>

    <!-- Notifikasi -->
    <div class="col-12">
        <div class="card-clean p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Notifikasi Terbaru</h6>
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
        const isManager = window.getSiprakaRole() === 'manager';
        document.getElementById('pageHeadingTitle').textContent = isManager ? 'Profil Manager' : 'Profil Administrator';
        try {
            const res = await window.siprakaFetch('/api/profile');
            const d = res?.data || {};
            const nama = d.nama_lengkap || d.email || '-';
            document.getElementById('profHeaderName').textContent = nama;
            document.getElementById('profHeaderEmail').textContent = d.email || '-';
            document.getElementById('profHeaderRole').innerHTML = statusBadge(d.role || 'admin');
            document.getElementById('profHeaderNip').textContent = d.nip || '-';
            document.getElementById('profHeaderJabatan').textContent = d.jabatan || '-';
            document.getElementById('profHeaderDivisi').textContent = d.divisi || '-';

            if (d.foto_profil) {
                const img = document.getElementById('profAvatarImg');
                img.src = d.foto_profil;
                img.classList.remove('d-none');
                document.getElementById('profAvatarInit').classList.add('d-none');
            } else {
                const init = nama.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                document.getElementById('profAvatarInit').textContent = init;
            }

            document.getElementById('profNama').value = d.nama_lengkap || '';
            document.getElementById('profNoHp').value = d.no_hp || '';
            document.getElementById('profAlamat').value = d.alamat || '';
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    async function loadNotifications() {
        const box = document.getElementById('notifList');
        try {
            const res = await window.siprakaFetch('/api/notifications');
            const items = res?.data?.notifications || [];
            if (!items.length) {
                box.innerHTML = '<div class="text-center text-muted py-3">Belum ada notifikasi.</div>';
                return;
            }
            box.innerHTML = items.map(n => `
                <div class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2 ${n.is_read ? 'opacity-75' : ''}">
                    <div>
                        <div class="fw-semibold">${escapeHtml(n.judul)} ${!n.is_read ? '<span class="badge bg-primary ms-1">Baru</span>' : ''}</div>
                        <div class="text-muted">${escapeHtml(n.pesan)}</div>
                    </div>
                    ${!n.is_read ? `<button class="btn btn-sm btn-outline-secondary py-0 px-2 text-nowrap" onclick="markNotifRead(${n.id})">Tandai Dibaca</button>` : ''}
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
            Swal.fire('Berhasil', res.message || 'Profil diperbarui.', 'success');
            loadProfileData();
            loadHeaderProfile();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    });

    document.getElementById('passwordForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const newPass = document.getElementById('newPassword').value;
        const confPass = document.getElementById('confirmPassword').value;
        if (newPass !== confPass) {
            return Swal.fire('Tidak Cocok', 'Konfirmasi password baru tidak sama.', 'warning');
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
            Swal.fire('Berhasil', res.message || 'Password berhasil diperbarui.', 'success');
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