@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<div class="p-4">
    <a href="/login" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1 small fw-semibold mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <h4 class="fw-bold mb-1">Daftar Akun</h4>
    <p class="text-muted small mb-4">Buat akun karyawan baru</p>

    <form id="registerForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Nama Lengkap *</label>
            <input type="text" id="regNama" class="form-control" required placeholder="Masukkan nama lengkap">
        </div>
        <div>
            <label class="form-label small fw-semibold">NIP *</label>
            <input type="text" id="regNip" class="form-control" required placeholder="Masukkan NIP">
        </div>
        <div>
            <label class="form-label small fw-semibold">Email *</label>
            <input type="email" id="regEmail" class="form-control" required placeholder="Masukkan email">
        </div>
        <div class="row g-2">
            <div class="col-6">
                <label class="form-label small fw-semibold">Jabatan <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="text" id="regJabatan" class="form-control" placeholder="Staf">
            </div>
            <div class="col-6">
                <label class="form-label small fw-semibold">Divisi <span class="text-muted fw-normal">(opsional)</span></label>
                <input type="text" id="regDivisi" class="form-control" placeholder="Umum">
            </div>
        </div>
        <div>
            <label class="form-label small fw-semibold">Password *</label>
            <input type="password" id="regPassword" class="form-control" required minlength="6" placeholder="Masukkan password">
        </div>
        <div>
            <label class="form-label small fw-semibold">Konfirmasi Password *</label>
            <input type="password" id="regPasswordConf" class="form-control" required minlength="6" placeholder="Ulangi password">
        </div>
        <div id="regError" class="alert alert-danger py-2 small d-none mb-0"></div>
        <button type="submit" id="btnRegSubmit" class="btn btn-primary w-100 mt-1">Daftar</button>
    </form>

    <div class="text-center mt-4 small text-muted">
        Sudah punya akun? <a href="/login" class="text-decoration-none fw-semibold">Masuk</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('regError');
        const btn = document.getElementById('btnRegSubmit');
        errBox.classList.add('d-none');

        const pass = document.getElementById('regPassword').value;
        const conf = document.getElementById('regPasswordConf').value;
        if (pass !== conf) {
            errBox.textContent = 'Konfirmasi password tidak sama.';
            errBox.classList.remove('d-none');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Mendaftarkan...';
        try {
            const resp = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    nama_lengkap: document.getElementById('regNama').value.trim(),
                    nip: document.getElementById('regNip').value.trim(),
                    email: document.getElementById('regEmail').value.trim(),
                    jabatan: document.getElementById('regJabatan').value.trim() || null,
                    divisi: document.getElementById('regDivisi').value.trim() || null,
                    password: pass,
                    password_confirmation: conf
                })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Registrasi gagal.');

            await Swal.fire('Registrasi Berhasil', json.message || 'Silakan masuk menggunakan NIP atau Email Anda.', 'success');
            window.location.href = '/login';
        } catch (err) {
            errBox.textContent = err.message;
            errBox.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Daftar';
        }
    });
</script>
@endpush