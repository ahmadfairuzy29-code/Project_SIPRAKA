@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="flex-fill d-flex flex-column justify-content-center p-4">
    <div class="text-center mb-4">
        <div class="brand-logo mb-3"><i class="bi bi-geo-alt-fill"></i></div>
        <h3 class="fw-bold mb-1" style="color:#2563EB;">SIPRAKA</h3>
        <p class="text-muted small mb-0">Presensi dan Rekap Karyawan</p>
    </div>

    <form id="loginForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">NIP atau Email</label>
            <input type="text" id="loginIdentifier" class="form-control" required placeholder="Masukkan NIP atau Email">
        </div>
        <div>
            <label class="form-label small fw-semibold">Password</label>
            <div class="input-group">
                <input type="password" id="loginPassword" class="form-control" required placeholder="Masukkan Password">
                <button class="btn btn-outline-secondary border-start-0" type="button" style="border-color:#CBD5E1;border-radius:0 0.65rem 0.65rem 0;" onclick="togglePass()">
                    <i id="passEye" class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="text-end">
            <a href="/forgot-password" class="small text-decoration-none fw-medium">Lupa Password?</a>
        </div>
        <div id="loginError" class="alert alert-danger py-2 small d-none mb-0"></div>
        <button type="submit" id="btnLoginSubmit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <div class="text-center mt-4 small text-muted">
        Belum Punya Akun? <a href="/register" class="text-decoration-none fw-semibold">Daftar</a>
    </div>

    <!-- Pintasan Demo Account untuk Uji 3 Role -->
    <div class="mt-4 pt-3 border-top">
        <div class="text-center text-muted mb-2" style="font-size:0.72rem;">Akun Demo Cepat (3 Role)</div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-light border btn-sm flex-fill" style="font-size:0.74rem;" onclick="fillLogin('EMP001','password123')">Karyawan</button>
            <button type="button" class="btn btn-light border btn-sm flex-fill" style="font-size:0.74rem;" onclick="fillLogin('MGR001','password123')">Manager</button>
            <button type="button" class="btn btn-light border btn-sm flex-fill" style="font-size:0.74rem;" onclick="fillLogin('ADM001','password123')">Admin</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function redirectIfLoggedIn() {
        const token = localStorage.getItem('sipraka_token');
        const role = localStorage.getItem('sipraka_role');
        if (token && role) {
            window.location.href = (role === 'admin' || role === 'manager') ? '/admin/dashboard' : '/employee/home';
        }
    })();

    function fillLogin(id, pass) {
        document.getElementById('loginIdentifier').value = id;
        document.getElementById('loginPassword').value = pass;
    }

    function togglePass() {
        const inp = document.getElementById('loginPassword');
        const icon = document.getElementById('passEye');
        const isPass = inp.type === 'password';
        inp.type = isPass ? 'text' : 'password';
        icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
    }

    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('loginError');
        const btn = document.getElementById('btnLoginSubmit');
        errBox.classList.add('d-none');
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        try {
            const resp = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    login: document.getElementById('loginIdentifier').value.trim(),
                    password: document.getElementById('loginPassword').value
                })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Login gagal.');

            const token = json.data?.token;
            const role = json.data?.role || json.data?.user?.role;
            localStorage.setItem('sipraka_token', token);
            localStorage.setItem('sipraka_role', role);

            window.location.href = (role === 'admin' || role === 'manager') ? '/admin/dashboard' : '/employee/home';
        } catch (err) {
            errBox.textContent = err.message;
            errBox.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Masuk';
        }
    });
</script>
@endpush