@extends('layouts.admin')

@section('title', 'Pengaturan Lokasi Kantor')
@section('page_title', 'Lokasi GPS & Radius Kantor')
@section('page_subtitle', 'Konfigurasi titik pusat geofencing Haversine (Khusus Administrator)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Koordinat Pusat Kantor</h6>
                <button type="button" id="btnUseMyLocation" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-crosshair me-1"></i>Gunakan Lokasi Saya Saat Ini
                </button>
            </div>

            <form id="locationForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kantor *</label>
                    <input type="text" id="namaKantor" class="form-control" required placeholder="Kantor Pusat SIPRAKA">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Latitude *</label>
                        <input type="number" step="0.00000001" id="latitude" class="form-control" required placeholder="-6.20000000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Longitude *</label>
                        <input type="number" step="0.00000001" id="longitude" class="form-control" required placeholder="106.81666600">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Radius Toleransi Absensi (Meter) *</label>
                    <div class="input-group">
                        <input type="number" min="10" max="5000" id="radiusMeter" class="form-control" required placeholder="100">
                        <span class="input-group-text">meter</span>
                    </div>
                    <div class="form-text">Karyawan di luar radius ini akan otomatis ditolak oleh validasi Haversine.</div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a id="mapsPreviewLink" href="#" target="_blank" class="btn btn-light border btn-sm d-none">
                        <i class="bi bi-map me-1"></i>Lihat di Google Maps
                    </a>
                    <button type="submit" id="btnSaveLocation" class="btn btn-primary ms-auto">
                        <i class="bi bi-save me-1"></i>Simpan Pengaturan Lokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateMapLink() {
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;
        const link = document.getElementById('mapsPreviewLink');
        if (lat && lng) {
            link.href = `https://www.google.com/maps?q=${lat},${lng}`;
            link.classList.remove('d-none');
        }
    }

    document.getElementById('btnUseMyLocation').addEventListener('click', () => {
        if (!navigator.geolocation) {
            return Swal.fire('Tidak Didukung', 'Browser Anda tidak mendukung fitur GPS Geolocation.', 'error');
        }
        Swal.fire({ title: 'Mengunci Lokasi GPS...', didOpen: () => Swal.showLoading(), allowOutsideClick: false });
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                Swal.close();
                document.getElementById('latitude').value = pos.coords.latitude.toFixed(8);
                document.getElementById('longitude').value = pos.coords.longitude.toFixed(8);
                updateMapLink();
                Swal.fire('Berhasil', 'Titik koordinat perangkat berhasil diambil.', 'success');
            },
            (err) => {
                Swal.fire('Gagal Membaca GPS', 'Pastikan izin lokasi browser dan GPS perangkat aktif.', 'error');
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    document.getElementById('locationForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnSaveLocation');
        btn.disabled = true;
        try {
            const payload = {
                nama_kantor: document.getElementById('namaKantor').value.trim(),
                latitude: parseFloat(document.getElementById('latitude').value),
                longitude: parseFloat(document.getElementById('longitude').value),
                radius_meter: parseInt(document.getElementById('radiusMeter').value, 10)
            };
            const res = await window.siprakaFetch('/api/admin/settings/location', {
                method: 'PUT',
                body: JSON.stringify(payload)
            });
            Swal.fire('Tersimpan', res.message || 'Pengaturan lokasi kantor berhasil diperbarui.', 'success');
            updateMapLink();
        } catch (err) {
            Swal.fire('Gagal Menyimpan', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    ['latitude', 'longitude'].forEach(id => document.getElementById(id).addEventListener('input', updateMapLink));

    window.initAdminPage = async function() {
        if (window.getSiprakaRole() !== 'admin') {
            Swal.fire('Akses Ditolak (403)', 'Fitur konfigurasi ini hanya dapat diakses oleh Administrator.', 'error')
                .then(() => window.location.href = '/admin/dashboard');
            return;
        }
        try {
            const res = await window.siprakaFetch('/api/admin/settings');
            const s = res?.data || {};
            document.getElementById('namaKantor').value = s.nama_kantor || '';
            document.getElementById('latitude').value = s.latitude || '';
            document.getElementById('longitude').value = s.longitude || '';
            document.getElementById('radiusMeter').value = s.radius_meter || 50;
            updateMapLink();
        } catch (err) {
            Swal.fire('Info', err.message, 'warning');
        }
    };
</script>
@endpush