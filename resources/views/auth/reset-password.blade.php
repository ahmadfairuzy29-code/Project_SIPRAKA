@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="p-4 flex-fill d-flex flex-column justify-content-center">
    <h4 class="fw-bold mb-1">Reset Password</h4>
    <p class="text-muted small mb-4">Masukkan kode dan password baru</p>

    <form id="resetForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" id="rpEmail" class="form-control" required placeholder="Masukkan email">
        </div>
        <div>
            <label class="form-label small fw-semibold">Kode Verifikasi</label>
            <input type="text" id="rpToken" class="form-control text-uppercase" required placeholder="Masukkan kode">
        </div>
        <div>
            <label class="form-label small fw-semibold">Password Baru</label>
            <input type="password" id="rpPassword" class="form-control" required minlength="6" placeholder="Masukkan password baru">
        </div>
        <div>
            <label class="form-label small fw-semibold">Konfirmasi Password</label>
            <input type="password" id="rpPasswordConf" class="form-control" required minlength="6" placeholder="Ulangi password baru">
        </div>
        <div id="rpError" class="alert alert-danger py-2 small d-none mb-0"></div>
        <button type="submit" id="btnRpSubmit" class="btn btn-primary w-100">Reset Password</button>
    </form>

    <div class="text-center mt-4">
        <a href="/login" class="small text-decoration-none fw-semibold">Kembali ke Login</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const params = new URLSearchParams(window.location.search);
    if (params.get('email')) document.getElementById('rpEmail').value = params.get('email');
    if (params.get('token')) document.getElementById('rpToken').value = params.get('token');

    document.getElementById('resetForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('rpError');
        const btn = document.getElementById('btnRpSubmit');
        errBox.classList.add('d-none');

        const pass = document.getElementById('rpPassword').value;
        const conf = document.getElementById('rpPasswordConf').value;
        if (pass !== conf) {
            errBox.textContent = 'Konfirmasi password baru tidak sama.';
            errBox.classList.remove('d-none');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        try {
            const resp = await fetch('/api/auth/reset-password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('rpEmail').value.trim(),
                    token: document.getElementById('rpToken').value.trim(),
                    password: pass,
                    password_confirmation: conf
                })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Gagal mereset password.');
            await Swal.fire('Berhasil', json.message, 'success');
            window.location.href = '/login';
        } catch (err) {
            errBox.textContent = err.message;
            errBox.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Reset Password';
        }
    });
</script>
@endpush