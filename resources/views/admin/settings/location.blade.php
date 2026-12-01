@extends('layouts.admin')

@section('title', 'Pengaturan Lokasi Kantor')
@section('page_title', 'Pengaturan Lokasi Kantor')
@section('page_subtitle', 'Titik koordinat dan radius yang valid untuk absensi')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Data Lokasi</h6>
                <button type="button" id="btnUseMyLocation" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-crosshair me-1"></i>Gunakan Lokasi Saya
                </button>
            </div>
            <form id="locationForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kantor *</label>
                    <input type="text" id="namaKantor" class="form-control" required placeholder="Kantor Pusat">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Latitude *</label>
                        <input type="number" step="0.00000001" id="latitude" class="form-control" required placeholder="5.18010000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Longitude *</label>
                        <input type="number" step="0.00000001" id="longitude" class="form-control" required placeholder="97.14120000">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Radius (meter) *</label>
                    <input type="number" min="10" max="10000" id="radiusMeter" class="form-control" required placeholder="100">
                </div>
                <button type="submit" id="btnSaveLocation" class="btn btn-primary fw-medium">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Pratinjau Peta Sesuai Figma -->
    <div class="col-lg-6">
        <div class="card-clean p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Pratinjau Peta</h6>
                <a id="mapsPreviewLink" href="#" target="_blank" class="small text-decoration-none d-none">
                    Buka Google Maps <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
            <div class="flex-fill rounded-3 d-flex flex-column align-items-center justify-content-center p-4" style="background:#E2E8F0;min-height:260px;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width:165px;height:165px;border:2px solid #2563EB;background:rgba(37,99,235,0.12);">
                    <div class="rounded-circle" style="width:16px;height:16px;background:#2563EB;box-shadow:0 0 0 6px rgba(37,99,235,0.2);"></div>
                </div>
                <div class="fw-semibold text-dark" id="previewRadiusText">Radius 100 m</div>
                <small class="text-muted mt-1" id="previewCoordText">Koordinat: -</small>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updatePreview() {
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;
        const rad = document.getElementById('radiusMeter').value || 0;
        const link = document.getElementById('mapsPreviewLink');

        document.getElementById('previewRadiusText').textContent = `Radius ${rad} m`;
        if (lat && lng) {
            document.getElementById('previewCoordText').textContent = `Koordinat: ${lat}, ${lng}`;
            link.href = `https://www.google.com/maps?q=${lat},${lng}`;
            link.classList.remove('d-none');
        }
    }

    document.getElementById('btnUseMyLocation').addEventListener('click', () => {
        if (!navigator.geolocation) {
            return Swal.fire('Tidak Didukung', 'Browser tidak mendukung GPS Geolocation.', 'error');
        }
        Swal.fire({ title: 'Mengunci GPS...', didOpen: () => Swal.showLoading(), allowOutsideClick: false });
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                Swal.close();
                document.getElementById('latitude').value = pos.coords.latitude.toFixed(8);
                document.getElementById('longitude').value = pos.coords.longitude.toFixed(8);
                updatePreview();
                Swal.fire('Berhasil', 'Titik koordinat perangkat berhasil diambil.', 'success');
            },
            () => Swal.fire('Gagal Membaca GPS', 'Pastikan izin lokasi browser dan GPS aktif.', 'error'),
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
            Swal.fire('Tersimpan', res.message || 'Pengaturan lokasi kantor diperbarui.', 'success');
            updatePreview();
        } catch (err) {
            Swal.fire('Gagal Menyimpan', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    ['latitude', 'longitude', 'radiusMeter'].forEach(id => document.getElementById(id).addEventListener('input', updatePreview));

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
            document.getElementById('radiusMeter').value = s.radius_meter || 100;
            updatePreview();
        } catch (err) {
            Swal.fire('Info', err.message, 'warning');
        }
    };
</script>
@endpush