@extends('layouts.auth')

@section('title', 'SIPRAKA')

@section('content')
<div class="flex-fill d-flex flex-column align-items-center justify-content-center p-4 text-center">
    <div class="brand-logo mb-3 shadow-sm" style="width:72px;height:72px;font-size:2rem;border-radius:1.25rem;">
        <i class="bi bi-geo-alt-fill"></i>
    </div>
    <h2 class="fw-bold mb-1" style="color:#2563EB;letter-spacing:0.04em;">SIPRAKA</h2>
    <p class="text-muted small mb-4">Presensi dan Rekap Karyawan</p>
    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
</div>
@endsection

@push('scripts')
<script>
    setTimeout(() => {
        const token = localStorage.getItem('sipraka_token');
        const role = localStorage.getItem('sipraka_role');
        if (token && role) {
            window.location.href = (role === 'admin' || role === 'manager') ? '/admin/dashboard' : '/employee/home';
            return;
        }
        const seenOnboarding = localStorage.getItem('sipraka_onboarding_seen');
        window.location.href = seenOnboarding ? '/login' : '/onboarding';
    }, 1500);
</script>
@endpush