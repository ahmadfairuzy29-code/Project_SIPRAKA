@extends('layouts.employee')

@section('title', 'Profil')

@section('content')
<div class="emp-card p-4 text-center mb-3">
    <img id="epImg" src="" alt="Foto" class="rounded-circle object-fit-cover mb-2 d-none mx-auto" style="width:76px;height:76px;">
    <div id="epInit" class="rounded-circle bg-primary-subtle text-primary fw-bold fs-3 d-flex align-items-center justify-content-center mx-auto mb-2" style="width:76px;height:76px;">--</div>
    <h5 id="epName" class="fw-bold mb-0">Memuat...</h5>
    <div class="text-muted small">NIP <span id="epNipTop">-</span></div>
</div>

<div class="emp-card p-3 mb-3 small d-flex flex-column gap-2">
    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Nomor Induk</span><strong id="epNip">-</strong></div>
    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Email</span><strong id="epEmail">-</strong></div>
    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Nomor HP</span><strong id="epHp">-</strong></div>
    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Jabatan</span><strong id="epJabatan">-</strong></div>
    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Divisi</span><strong id="epDivisi">-</strong></div>
    <div class="d-flex justify-content-between py-1"><span class="text-muted">Alamat</span><strong id="epAlamat" class="text-end">-</strong></div>
</div>

<div class="d-grid gap-2">
    <a href="/employee/profile/edit" class="btn btn-primary py-2">Edit Profil</a>
    <a href="/change-password" class="btn btn-light border py-2 fw-semibold">Ganti Password</a>
    <button type="button" class="btn btn-outline-danger py-2 fw-semibold" style="border-radius:0.65rem;" onclick="empLogout()">Keluar</button>
</div>
@endsection

@push('scripts')
<script>
    window.initEmployeePage = async function() {
        try {
            const res = await window.siprakaFetch('/api/profile');
            const d = res?.data || {};
            const nama = d.nama_lengkap || '-';
            document.getElementById('epName').textContent = nama;
            document.getElementById('epNipTop').textContent = d.nip || '-';
            document.getElementById('epNip').textContent = d.nip || '-';
            document.getElementById('epEmail').textContent = d.email || '-';
            document.getElementById('epHp').textContent = d.no_hp || '-';
            document.getElementById('epJabatan').textContent = d.jabatan || '-';
            document.getElementById('epDivisi').textContent = d.divisi || '-';
            document.getElementById('epAlamat').textContent = d.alamat || '-';

            if (d.foto_profil) {
                const img = document.getElementById('epImg');
                img.src = d.foto_profil;
                img.classList.remove('d-none');
                document.getElementById('epInit').classList.add('d-none');
            } else {
                const init = nama.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                document.getElementById('epInit').textContent = init;
            }
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    };

    async function empLogout() {
        const conf = await Swal.fire({
            title: 'Keluar dari SIPRAKA?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#DC2626'
        });
        if (!conf.isConfirmed) return;
        try { await window.siprakaFetch('/api/auth/logout', { method: 'POST' }); } catch (e) {}
        localStorage.removeItem('sipraka_token');
        localStorage.removeItem('sipraka_role');
        window.location.href = '/login';
    }
</script>
@endpush