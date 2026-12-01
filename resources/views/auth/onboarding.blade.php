@extends('layouts.auth')

@section('title', 'Selamat Datang')

@section('content')
<div class="flex-fill d-flex flex-column justify-content-between p-4">
    <div class="text-end">
        <button type="button" class="btn btn-link text-decoration-none text-muted small fw-semibold p-0" onclick="finishOnboarding()">
            Lewati
        </button>
    </div>

    <div class="text-center my-auto px-2">
        <div class="rounded-4 d-inline-flex align-items-center justify-content-center mb-4" style="width:120px;height:120px;background:#EFF6FF;color:#2563EB;">
            <i id="obIcon" class="bi bi-geo-alt-fill" style="font-size:3.2rem;"></i>
        </div>
        <h4 id="obTitle" class="fw-bold mb-2">Absen Mudah dengan GPS dan Selfie</h4>
        <p id="obDesc" class="text-muted small mb-4">Catat kehadiran dari ponsel selama kamu berada di radius kantor.</p>
        <div class="d-flex justify-content-center gap-2 mb-3">
            <span class="ob-dot rounded-pill bg-primary" style="width:24px;height:7px;"></span>
            <span class="ob-dot rounded-pill bg-secondary-subtle" style="width:8px;height:7px;"></span>
            <span class="ob-dot rounded-pill bg-secondary-subtle" style="width:8px;height:7px;"></span>
        </div>
    </div>

    <div class="d-grid gap-2">
        <button type="button" id="btnNextOb" class="btn btn-primary" onclick="nextSlide()">Lanjut</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const slides = [
        {
            icon: 'bi-geo-alt-fill',
            title: 'Absen Mudah dengan GPS dan Selfie',
            desc: 'Catat kehadiran dari ponsel selama kamu berada di radius kantor.'
        },
        {
            icon: 'bi-file-earmark-check-fill',
            title: 'Ajukan Izin, Sakit & Cuti Praktis',
            desc: 'Kirim permohonan beserta bukti lampiran dan pantau status persetujuan secara langsung.'
        },
        {
            icon: 'bi-bar-chart-line-fill',
            title: 'Riwayat & Rekap Transparan',
            desc: 'Pantau riwayat kehadiran bulanan, jam masuk-pulang, dan notifikasi pengingat harian.'
        }
    ];
    let idx = 0;

    function finishOnboarding() {
        localStorage.setItem('sipraka_onboarding_seen', '1');
        window.location.href = '/login';
    }

    function nextSlide() {
        idx++;
        if (idx >= slides.length) return finishOnboarding();
        const s = slides[idx];
        document.getElementById('obIcon').className = `bi ${s.icon}`;
        document.getElementById('obTitle').textContent = s.title;
        document.getElementById('obDesc').textContent = s.desc;
        document.getElementById('btnNextOb').textContent = idx === slides.length - 1 ? 'Mulai Sekarang' : 'Lanjut';
        document.querySelectorAll('.ob-dot').forEach((d, i) => {
            d.className = i === idx ? 'ob-dot rounded-pill bg-primary' : 'ob-dot rounded-pill bg-secondary-subtle';
            d.style.width = i === idx ? '24px' : '8px';
        });
    }
</script>
@endpush