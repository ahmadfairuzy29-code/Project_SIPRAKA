@extends('layouts.employee')

@section('title', 'Konfirmasi Absensi')
@section('hide_bottom_nav', true)

@section('content')
<div class="d-flex flex-column align-items-center justify-content-center text-center py-5 px-2" style="min-height:85vh;">
    <div id="resIconCircle" class="rounded-circle d-flex align-items-center justify-content-center mb-4" style="width:110px;height:110px;">
        <i id="resIcon" class="bi fs-1"></i>
    </div>

    <h4 id="resTitle" class="fw-bold mb-2">Memuat...</h4>
    <p id="resSubtitle" class="text-muted small mb-4">-</p>

    <div class="emp-card p-3 w-100 text-start small mb-4">
        <div class="fw-bold mb-2" id="resDetailHeading">Detail Absensi</div>
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted" id="resDetailText">-</span>
            <span id="resStatusBadge"></span>
        </div>
    </div>

    <div class="d-grid gap-2 w-100">
        <a id="btnPrimaryAction" href="/employee/home" class="btn btn-primary py-2">Kembali ke Beranda</a>
        <a id="btnSecondaryAction" href="/employee/home" class="btn btn-light border py-2 d-none">Kembali ke Beranda</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.initEmployeePage = function() {
        const raw = sessionStorage.getItem('sipraka_attendance_result');
        if (!raw) {
            window.location.href = '/employee/home';
            return;
        }
        const r = JSON.parse(raw);
        const circle = document.getElementById('resIconCircle');
        const icon = document.getElementById('resIcon');

        if (r.success) {
            circle.style.background = '#DCFCE7';
            icon.className = 'bi bi-check-lg text-success';
            icon.style.fontSize = '3.5rem';
            document.getElementById('resTitle').textContent = 'Absensi Berhasil';
            const waktu = r.mode === 'check-in' ? formatTimeShort(r.attendance?.jam_masuk) : formatTimeShort(r.attendance?.jam_pulang);
            document.getElementById('resSubtitle').textContent = r.mode === 'check-in'
                ? `Kamu tercatat ${r.attendance?.status || 'hadir'} pukul ${waktu}.`
                : `Absen pulang berhasil dicatat pukul ${waktu}.`;
            document.getElementById('resDetailText').textContent = `${r.nama_kantor} · ${r.jarak_meter ?? 0} m dari titik absen`;
            document.getElementById('resStatusBadge').innerHTML = statusBadge(r.attendance?.status || 'hadir');
        } else {
            circle.style.background = '#FEE2E2';
            icon.className = 'bi bi-exclamation-lg text-danger';
            icon.style.fontSize = '3.5rem';
            document.getElementById('resTitle').textContent = 'Absensi tidak dapat dikirim';
            document.getElementById('resSubtitle').textContent = r.message || 'Periksa koneksi internet atau lokasi GPS lalu coba lagi.';
            document.getElementById('resDetailHeading').textContent = 'Detail';
            document.getElementById('resDetailText').textContent = 'Data absensi belum tersimpan';
            document.getElementById('resStatusBadge').innerHTML = statusBadge('ditolak');

            const retryUrl = r.mode === 'check-out' ? '/employee/check-out' : '/employee/check-in';
            const btnPrimary = document.getElementById('btnPrimaryAction');
            btnPrimary.href = retryUrl;
            btnPrimary.textContent = 'Coba Lagi';
            document.getElementById('btnSecondaryAction').classList.remove('d-none');
        }
    };
</script>
@endpush