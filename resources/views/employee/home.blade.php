@extends('layouts.employee')

@section('title', 'Beranda')

@section('content')
<!-- Header Sapaan & Notifikasi -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="text-muted small" id="greetingText">Selamat pagi</div>
        <h5 class="fw-bold mb-0" id="homeUserName">Memuat...</h5>
    </div>
    <a href="/employee/notifications" class="btn btn-white bg-white border rounded-circle position-relative d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
        <i class="bi bi-bell fs-5 text-dark"></i>
        <span id="notifDot" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="font-size:0.65rem;">0</span>
    </a>
</div>

<!-- Kartu Utama Tanggal, Jam Kerja & Tombol Absen -->
<div class="emp-card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <div class="fw-semibold small text-dark" id="homeDateText">-</div>
            <div class="text-muted" style="font-size:0.8rem;" id="homeWorkHours">Jam kerja 08:00 - 17:00</div>
        </div>
        <div id="homeTodayBadge"><span class="pill-badge pill-belum">Belum Absen</span></div>
    </div>

    <div class="text-center py-2 mb-3 rounded-3" style="background:#F8FAFC;">
        <div class="fw-bold" style="font-size:1.85rem;color:#2563EB;letter-spacing:0.03em;" id="homeLiveClock">--:--:--</div>
        <div class="small text-muted" id="homeTodayTimes">Masuk: - · Pulang: -</div>
    </div>

    <div class="row g-2">
        <div class="col-6">
            <a href="/employee/check-in" id="btnGoCheckIn" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i> Absen Masuk
            </a>
        </div>
        <div class="col-6">
            <a href="/employee/check-out" id="btnGoCheckOut" class="btn btn-outline-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="border-radius:0.65rem;">
                <i class="bi bi-box-arrow-right"></i> Absen Pulang
            </a>
        </div>
    </div>
</div>

<!-- Ringkasan Bulan Ini -->
<h6 class="fw-bold mb-2">Ringkasan Bulan Ini</h6>
<div class="row g-2 mb-3">
    <div class="col-6">
        <div class="emp-card p-3">
            <div class="text-muted small mb-1">Hadir</div>
            <h4 class="fw-bold mb-0" style="color:#16A34A;"><span id="mHadir">0</span> <small class="fs-6 fw-normal text-muted">hari</small></h4>
        </div>
    </div>
    <div class="col-6">
        <div class="emp-card p-3">
            <div class="text-muted small mb-1">Terlambat</div>
            <h4 class="fw-bold mb-0" style="color:#D97706;"><span id="mTerlambat">0</span> <small class="fs-6 fw-normal text-muted">hari</small></h4>
        </div>
    </div>
    <div class="col-6">
        <div class="emp-card p-3">
            <div class="text-muted small mb-1">Izin / Sakit / Cuti</div>
            <h4 class="fw-bold mb-0" style="color:#2563EB;"><span id="mIzin">0</span> <small class="fs-6 fw-normal text-muted">hari</small></h4>
        </div>
    </div>
    <div class="col-6">
        <div class="emp-card p-3">
            <div class="text-muted small mb-1">Alfa</div>
            <h4 class="fw-bold mb-0" style="color:#DC2626;"><span id="mAlfa">0</span> <small class="fs-6 fw-normal text-muted">hari</small></h4>
        </div>
    </div>
</div>

<!-- Pintasan Cepat -->
<div class="emp-card p-3 d-flex justify-content-between align-items-center">
    <div class="small">
        <div class="fw-semibold">Perlu mengajukan izin atau sakit?</div>
        <div class="text-muted" style="font-size:0.78rem;">Pantau status persetujuan secara real-time</div>
    </div>
    <a href="/employee/leaves/status" class="btn btn-light border btn-sm fw-semibold text-primary text-nowrap">Status Izin</a>
</div>
@endsection

@push('scripts')
<script>
    function updateHomeClock() {
        const now = new Date();
        const h = now.getHours();
        const greet = h < 11 ? 'Selamat pagi' : (h < 15 ? 'Selamat siang' : (h < 18 ? 'Selamat sore' : 'Selamat malam'));
        document.getElementById('greetingText').textContent = greet;
        document.getElementById('homeDateText').textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
        document.getElementById('homeLiveClock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    setInterval(updateHomeClock, 1000);
    updateHomeClock();

    window.initEmployeePage = async function() {
        try {
            const [profRes, todayRes, notifRes] = await Promise.all([
                window.siprakaFetch('/api/profile'),
                window.siprakaFetch('/api/attendance/today'),
                window.siprakaFetch('/api/notifications')
            ]);

            document.getElementById('homeUserName').textContent = profRes?.data?.nama_lengkap || 'Karyawan';

            const unread = notifRes?.data?.unread_count || 0;
            const dot = document.getElementById('notifDot');
            if (unread > 0) {
                dot.textContent = unread > 9 ? '9+' : unread;
                dot.classList.remove('d-none');
            }

            const td = todayRes?.data || {};
            const setting = td.office_setting;
            if (setting) {
                document.getElementById('homeWorkHours').textContent =
                    'Jam kerja ' + formatTimeShort(setting.jam_masuk) + ' - ' + formatTimeShort(setting.jam_pulang);
            }

            const att = td.attendance;
            const btnIn = document.getElementById('btnGoCheckIn');
            const btnOut = document.getElementById('btnGoCheckOut');

            if (att) {
                document.getElementById('homeTodayBadge').innerHTML = statusBadge(att.status);
                document.getElementById('homeTodayTimes').textContent =
                    'Masuk: ' + formatTimeShort(att.jam_masuk) + ' · Pulang: ' + formatTimeShort(att.jam_pulang);

                if (['izin', 'sakit', 'cuti'].includes(att.status)) {
                    const labelStatus = att.status.charAt(0).toUpperCase() + att.status.slice(1);
                    btnIn.classList.add('disabled');
                    btnIn.innerHTML = '<i class="bi bi-calendar-check"></i> Sedang ' + labelStatus;
                } else if (att.jam_masuk) {
                    btnIn.classList.add('disabled');
                    btnIn.innerHTML = '<i class="bi bi-check2"></i> Sudah Masuk';
                }

                if (att.jam_pulang || !att.jam_masuk) {
                    btnOut.classList.add('disabled');
                    if (att.jam_pulang) btnOut.innerHTML = '<i class="bi bi-check2"></i> Sudah Pulang';
                }
            } else {
                btnOut.classList.add('disabled');
            }

            const ring = td.ringkasan_bulan_ini || {};
            document.getElementById('mHadir').textContent = ring.hadir ?? 0;
            document.getElementById('mTerlambat').textContent = ring.terlambat ?? 0;
            document.getElementById('mIzin').textContent = ring.izin ?? 0;
            document.getElementById('mAlfa').textContent = ring.alfa ?? 0;
        } catch (err) {
            Swal.fire('Gagal Memuat Beranda', err.message, 'error');
        }
    };
</script>
@endpush