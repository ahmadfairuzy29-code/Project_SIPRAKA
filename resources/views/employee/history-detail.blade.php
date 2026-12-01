@extends('layouts.employee')

@section('title', 'Detail Presensi')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="/employee/history" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h5 class="fw-bold mb-0">Detail Presensi</h5>
    </div>
    <div id="detStatus"></div>
</div>

<div class="emp-card p-3 mb-3 small d-flex flex-column gap-3">
    <div>
        <div class="text-muted">Tanggal</div>
        <div class="fw-semibold" id="detTanggal">-</div>
    </div>
    <div>
        <div class="text-muted">Jam</div>
        <div class="fw-semibold" id="detJam">-</div>
    </div>
    <div>
        <div class="text-muted">Lokasi Masuk</div>
        <div class="fw-semibold" id="detLokMasuk">-</div>
    </div>
    <div>
        <div class="text-muted">Lokasi Pulang</div>
        <div class="fw-semibold" id="detLokPulang">-</div>
    </div>
</div>

<div class="emp-card p-3">
    <h6 class="fw-bold small mb-3">Foto Selfie</h6>
    <div class="row g-2">
        <div class="col-6">
            <div class="text-muted small mb-1">Selfie Masuk</div>
            <img id="imgMasuk" src="" class="img-fluid rounded-3 d-none border" alt="Selfie Masuk">
            <div id="noImgMasuk" class="p-4 bg-light rounded-3 text-center text-muted small">Tidak ada foto</div>
        </div>
        <div class="col-6">
            <div class="text-muted small mb-1">Selfie Pulang</div>
            <img id="imgPulang" src="" class="img-fluid rounded-3 d-none border" alt="Selfie Pulang">
            <div id="noImgPulang" class="p-4 bg-light rounded-3 text-center text-muted small">Tidak ada foto</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const attId = @json($id);

    window.initEmployeePage = async function() {
        try {
            const res = await window.siprakaFetch(`/api/attendance/history/${attId}`);
            const a = res?.data || {};
            document.getElementById('detStatus').innerHTML = statusBadge(a.status);
            document.getElementById('detTanggal').textContent = formatDateID(a.tanggal, true);
            document.getElementById('detJam').textContent = `Masuk ${formatTimeShort(a.jam_masuk)} · Pulang ${formatTimeShort(a.jam_pulang)}`;
            document.getElementById('detLokMasuk').innerHTML = (a.lat_masuk && a.long_masuk)
                ? `${a.lat_masuk}, ${a.long_masuk} <a href="https://www.google.com/maps?q=${a.lat_masuk},${a.long_masuk}" target="_blank" class="ms-1 small">Maps</a>` : '-';
            document.getElementById('detLokPulang').innerHTML = (a.lat_pulang && a.long_pulang)
                ? `${a.lat_pulang}, ${a.long_pulang} <a href="https://www.google.com/maps?q=${a.lat_pulang},${a.long_pulang}" target="_blank" class="ms-1 small">Maps</a>` : '-';

            if (a.foto_masuk_url) {
                const img = document.getElementById('imgMasuk');
                img.src = a.foto_masuk_url;
                img.classList.remove('d-none');
                document.getElementById('noImgMasuk').classList.add('d-none');
            }
            if (a.foto_pulang_url) {
                const img = document.getElementById('imgPulang');
                img.src = a.foto_pulang_url;
                img.classList.remove('d-none');
                document.getElementById('noImgPulang').classList.add('d-none');
            }
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    };
</script>
@endpush