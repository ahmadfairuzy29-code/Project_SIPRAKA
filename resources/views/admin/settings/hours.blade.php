@extends('layouts.admin')

@section('title', 'Pengaturan Jam Kerja')
@section('page_title', 'Pengaturan Jam Kerja')
@section('page_subtitle', 'Atur jam masuk, batas terlambat, dan jam pulang')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-clean p-4">
            <h6 class="fw-bold mb-3">Aturan Jam Kerja</h6>
            <form id="hoursForm">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Jam Masuk *</label>
                    <input type="time" step="1" id="jamMasuk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Batas Terlambat *</label>
                    <input type="time" step="1" id="batasTerlambat" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Jam Pulang *</label>
                    <input type="time" step="1" id="jamPulang" class="form-control" required>
                </div>
                <button type="submit" id="btnSaveHours" class="btn btn-primary fw-medium">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Aturan Status Kehadiran Sesuai Figma -->
    <div class="col-lg-5">
        <div class="card-clean p-4 h-100">
            <h6 class="fw-bold mb-3">Aturan Status Kehadiran</h6>
            <div class="d-flex flex-column gap-3 small">
                <div class="p-3 rounded-3" style="background:#F0FDF4;border:1px solid #BBF7D0;">
                    <div class="mb-1"><span class="pill-badge pill-hadir">Hadir</span></div>
                    <div class="text-muted">Absen masuk sebelum atau tepat pada batas terlambat (<strong id="ruleBatas1">08:15</strong>) tercatat <strong>Hadir</strong>.</div>
                </div>
                <div class="p-3 rounded-3" style="background:#FFFBEB;border:1px solid #FDE68A;">
                    <div class="mb-1"><span class="pill-badge pill-terlambat">Terlambat</span></div>
                    <div class="text-muted">Absen masuk setelah batas terlambat (<strong id="ruleBatas2">08:15</strong>) tercatat <strong>Terlambat</strong>.</div>
                </div>
                <div class="p-3 rounded-3 bg-light border">
                    <div class="fw-semibold mb-1 text-dark"><i class="bi bi-clock me-1 text-primary"></i>Jam Pulang</div>
                    <div class="text-muted">Absen pulang hanya dapat dilakukan mulai pukul <strong id="rulePulang">17:00</strong>.</div>
                </div>
            </div>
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

    function updateRulePreview() {
        const b = formatTimeShort(document.getElementById('batasTerlambat').value || '08:15');
        const p = formatTimeShort(document.getElementById('jamPulang').value || '17:00');
        document.getElementById('ruleBatas1').textContent = b;
        document.getElementById('ruleBatas2').textContent = b;
        document.getElementById('rulePulang').textContent = p;
    }

    ['jamMasuk', 'batasTerlambat', 'jamPulang'].forEach(id =>
        document.getElementById(id).addEventListener('input', updateRulePreview)
    );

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
            Swal.fire('Tersimpan', res.message || 'Pengaturan jam kerja berhasil diperbarui.', 'success');
            updateRulePreview();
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
            updateRulePreview();
        } catch (err) {
            Swal.fire('Info', err.message, 'warning');
        }
    };
</script>
@endpush