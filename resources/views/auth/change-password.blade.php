@extends('layouts.auth')

@section('title', 'Ganti Password')

@section('content')
<div class="p-4">
    <a href="javascript:history.back()" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1 small fw-semibold mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <h4 class="fw-bold mb-1">Ganti Password</h4>
    <p class="text-muted small mb-4">Buat password baru untuk akunmu</p>

    <form id="changePassForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Password Lama</label>
            <input type="password" id="cpOld" class="form-control" required placeholder="Masukkan password lama">
        </div>
        <div>
            <label class="form-label small fw-semibold">Password Baru</label>
            <input type="password" id="cpNew" class="form-control" required minlength="6" placeholder="Masukkan password baru">
        </div>
        <div>
            <label class="form-label small fw-semibold">Konfirmasi Password</label>
            <input type="password" id="cpConf" class="form-control" required minlength="6" placeholder="Ulangi password baru">
        </div>
        <div id="cpError" class="alert alert-danger py-2 small d-none mb-0"></div>
        <button type="submit" id="btnCpSubmit" class="btn btn-primary w-100 mt-1">Simpan Password</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    if (!localStorage.getItem('sipraka_token')) {
        window.location.href = '/login';
    }

    document.getElementById('changePassForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('cpError');
        const btn = document.getElementById('btnCpSubmit');
        errBox.classList.add('d-none');

        const newP = document.getElementById('cpNew').value;
        const confP = document.getElementById('cpConf').value;
        if (newP !== confP) {
            errBox.textContent = 'Konfirmasi password baru tidak sama.';
            errBox.classList.remove('d-none');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        try {
            const resp = await fetch('/api/auth/change-password', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('sipraka_token')
                },
                body: JSON.stringify({
                    current_password: document.getElementById('cpOld').value,
                    password: newP,
                    password_confirmation: confP
                })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Gagal mengganti password.');
            await Swal.fire('Berhasil', json.message, 'success');
            history.back();
        } catch (err) {
            errBox.textContent = err.message;
            errBox.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan Password';
        }
    });
</script>
@endpush