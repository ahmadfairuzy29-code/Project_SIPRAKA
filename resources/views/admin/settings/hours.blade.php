@extends('layouts.admin')

@section('title', 'Pengaturan Jam Kerja')
@section('page_title', 'Pengaturan Jam Kerja Kantor')
@section('page_subtitle', 'Atur jadwal masuk, batas toleransi terlambat, dan jam pulang (Khusus Administrator)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-clean p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-fill text-primary me-2"></i>Jadwal Operasional Harian</h6>
            <form id="hoursForm">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jam Masuk *</label>
                        <input type="time" step="1" id="jamMasuk" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Batas Terlambat *</label>
                        <input type="time" step="1" id="batasTerlambat" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jam Pulang *</label>
                        <input type="time" step="1" id="jamPulang" class="form-control" required>
                    </div>
                </div>
                <div class="alert alert-info small py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Absensi masuk setelah <strong>Batas Terlambat</strong> otomatis tercatat berstatus <em>terlambat</em>.
                </div>
                <div class="text-end">
                    <button type="submit" id="btnSaveHours" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Jam Kerja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function normalizeTime(val) {
        if (!val) return '';
        return val.length === 5 ? `${val}:00` : val;
    }

    document.getElementById('hoursForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnSaveHours');
        btn.disabled = true;
        try {
            const payload = {
                jam_masuk: normalizeTime(document.getElementById('jamMasuk').value),
                batas_terlambat: normalizeTime(document.getElementById('batasTerlambat').value),
                jam_pulang: normalizeTime(document.getElementById('jamPulang').value)
            };
            const res = await window.siprakaFetch('/api/admin/settings/hours', {
                method: 'PUT',
                body: JSON.stringify(payload)
            });
            Swal.fire('Tersimpan', res.message || 'Jam kerja berhasil diperbarui.', 'success');
        } catch (err) {
            Swal.fire('Gagal Menyimpan', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    window.initAdminPage = async function() {
        if (window.getSiprakaRole() !== 'admin') {
            Swal.fire('Akses Ditolak (403)', 'Fitur konfigurasi ini hanya dapat diakses oleh Administrator.', 'error')
                .then(() => window.location.href = '/admin/dashboard');
            return;
        }
        try {
            const res = await window.siprakaFetch('/api/admin/settings');
            const s = res?.data || {};
            document.getElementById('jamMasuk').value = s.jam_masuk || '08:00:00';
            document.getElementById('batasTerlambat').value = s.batas_terlambat || '08:15:00';
            document.getElementById('jamPulang').value = s.jam_pulang || '17:00:00';
        } catch (err) {
            Swal.fire('Info', err.message, 'warning');
        }
    };
</script>
@endpush