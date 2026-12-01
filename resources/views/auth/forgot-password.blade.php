@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
<div class="p-4 flex-fill d-flex flex-column justify-content-center">
    <h4 class="fw-bold mb-1">Lupa Password</h4>
    <p class="text-muted small mb-4">Masukkan email untuk menerima kode reset</p>

    <form id="forgotForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" id="fpEmail" class="form-control" required placeholder="Masukkan email">
        </div>
        <div id="fpError" class="alert alert-danger py-2 small d-none mb-0"></div>
        <button type="submit" id="btnFpSubmit" class="btn btn-primary w-100">Kirim Kode</button>
    </form>

    <div class="text-center mt-4">
        <a href="/login" class="small text-decoration-none fw-semibold">Kembali ke Login</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('forgotForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('fpError');
        const btn = document.getElementById('btnFpSubmit');
        errBox.classList.add('d-none');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
        try {
            const email = document.getElementById('fpEmail').value.trim();
            const resp = await fetch('/api/auth/forgot-password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email })
            });
            const json = await resp.json();
            if (!resp.ok) throw new Error(json.message || 'Gagal mengirim kode.');

            const token = json.data?.reset_token || '';
            await Swal.fire({
                title: 'Kode Reset Dibuat',
                html: `Gunakan kode verifikasi berikut:<br><h3 class="fw-bold text-primary mt-2">${token}</h3>`,
                icon: 'success',
                confirmButtonText: 'Lanjut Reset Password'
            });
            window.location.href = `/reset-password?email=${encodeURIComponent(email)}&token=${encodeURIComponent(token)}`;
        } catch (err) {
            errBox.textContent = err.message;
            errBox.classList.remove('d-none');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Kirim Kode';
        }
    });
</script>
@endpush