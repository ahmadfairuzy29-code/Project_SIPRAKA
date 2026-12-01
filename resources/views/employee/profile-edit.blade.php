@extends('layouts.employee')

@section('title', 'Edit Profil')

@section('content')
<div class="d-flex align-items-center gap-2 mb-3">
    <a href="/employee/profile" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Edit Profil</h5>
</div>

<div class="emp-card p-4">
    <div class="text-center mb-4">
        <img id="editImg" src="" alt="Foto" class="rounded-circle object-fit-cover mb-2 d-none mx-auto" style="width:76px;height:76px;">
        <div id="editInit" class="rounded-circle bg-primary-subtle text-primary fw-bold fs-3 d-flex align-items-center justify-content-center mx-auto mb-2" style="width:76px;height:76px;">--</div>
        <label for="editFoto" class="small text-primary fw-semibold" style="cursor:pointer;">Ubah foto profil</label>
        <input type="file" id="editFoto" class="d-none" accept="image/*">
    </div>

    <form id="editProfileForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Nama Lengkap *</label>
            <input type="text" id="editNama" class="form-control" required>
        </div>
        <div>
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" id="editEmail" class="form-control bg-light" readonly>
        </div>
        <div>
            <label class="form-label small fw-semibold">Nomor HP</label>
            <input type="text" id="editHp" class="form-control" placeholder="08xxxxxxxxxx">
        </div>
        <div>
            <label class="form-label small fw-semibold">Alamat</label>
            <textarea id="editAlamat" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" id="btnSaveProf" class="btn btn-primary py-2 mt-1">Simpan Perubahan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('editFoto').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const img = document.getElementById('editImg');
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
        document.getElementById('editInit').classList.add('d-none');
    });

    window.initEmployeePage = async function() {
        try {
            const res = await window.siprakaFetch('/api/profile');
            const d = res?.data || {};
            const nama = d.nama_lengkap || '';
            document.getElementById('editNama').value = nama;
            document.getElementById('editEmail').value = d.email || '';
            document.getElementById('editHp').value = d.no_hp || '';
            document.getElementById('editAlamat').value = d.alamat || '';

            if (d.foto_profil) {
                const img = document.getElementById('editImg');
                img.src = d.foto_profil;
                img.classList.remove('d-none');
                document.getElementById('editInit').classList.add('d-none');
            } else {
                const init = (nama || 'U').split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                document.getElementById('editInit').textContent = init;
            }
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    };

    document.getElementById('editProfileForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnSaveProf');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        const fd = new FormData();
        fd.append('nama_lengkap', document.getElementById('editNama').value.trim());
        fd.append('no_hp', document.getElementById('editHp').value.trim());
        fd.append('alamat', document.getElementById('editAlamat').value.trim());
        const file = document.getElementById('editFoto').files[0];
        if (file) fd.append('foto_profil', file);

        try {
            const res = await window.siprakaFetch('/api/profile/update', { method: 'POST', body: fd });
            await Swal.fire('Berhasil', res.message || 'Profil diperbarui.', 'success');
            window.location.href = '/employee/profile';
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan Perubahan';
        }
    });
</script>
@endpush