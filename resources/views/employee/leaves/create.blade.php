@extends('layouts.employee')

@section('title', 'Pengajuan Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Pengajuan Izin</h5>
        <small class="text-muted">Isi formulir pengajuan</small>
    </div>
    <a href="/employee/leaves/status" class="btn btn-light border btn-sm fw-semibold text-primary">Status Pengajuan</a>
</div>

<div class="emp-card p-3">
    <form id="leaveForm" class="d-flex flex-column gap-3">
        <div>
            <label class="form-label small fw-semibold">Jenis Pengajuan</label>
            <input type="hidden" id="leaveJenis" value="izin">
            <div class="row g-2">
                <div class="col-4"><button type="button" class="btn btn-primary btn-sm w-100 jenis-btn" data-jenis="izin">Izin</button></div>
                <div class="col-4"><button type="button" class="btn btn-outline-primary btn-sm w-100 jenis-btn" data-jenis="sakit">Sakit</button></div>
                <div class="col-4"><button type="button" class="btn btn-outline-primary btn-sm w-100 jenis-btn" data-jenis="cuti">Cuti</button></div>
            </div>
        </div>
        <div>
            <label class="form-label small fw-semibold">Tanggal Mulai *</label>
            <input type="date" id="leaveMulai" class="form-control" required>
        </div>
        <div>
            <label class="form-label small fw-semibold">Tanggal Selesai *</label>
            <input type="date" id="leaveSelesai" class="form-control" required>
        </div>
        <div>
            <label class="form-label small fw-semibold">Alasan *</label>
            <textarea id="leaveAlasan" class="form-control" rows="3" required placeholder="Tulis alasan pengajuan"></textarea>
        </div>
        <div>
            <label class="form-label small fw-semibold">Unggah lampiran <span class="text-muted fw-normal">(opsional, PDF/JPG/PNG max 3MB)</span></label>
            <input type="file" id="leaveFile" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <button type="submit" id="btnSubmitLeave" class="btn btn-primary py-2">Kirim Pengajuan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const _now = new Date();
    const _pad2 = n => String(n).padStart(2, '0');
    const todayIso = _now.getFullYear() + '-' + _pad2(_now.getMonth() + 1) + '-' + _pad2(_now.getDate());
    document.getElementById('leaveMulai').value = todayIso;
    document.getElementById('leaveSelesai').value = todayIso;

    document.querySelectorAll('.jenis-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.jenis-btn').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
            document.getElementById('leaveJenis').value = btn.dataset.jenis;
        });
    });

    document.getElementById('leaveForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitLeave');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        const fd = new FormData();
        fd.append('jenis', document.getElementById('leaveJenis').value);
        fd.append('tanggal_mulai', document.getElementById('leaveMulai').value);
        fd.append('tanggal_selesai', document.getElementById('leaveSelesai').value);
        fd.append('alasan', document.getElementById('leaveAlasan').value.trim());
        const file = document.getElementById('leaveFile').files[0];
        if (file) fd.append('file_lampiran', file);

        try {
            const res = await window.siprakaFetch('/api/leaves', { method: 'POST', body: fd });
            await Swal.fire('Terkirim', res.message || 'Pengajuan berhasil dikirim.', 'success');
            window.location.href = '/employee/leaves/status';
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Kirim Pengajuan';
        }
    });
</script>
@endpush