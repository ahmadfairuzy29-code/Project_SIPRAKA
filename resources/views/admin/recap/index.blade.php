@extends('layouts.admin')

@section('title', 'Rekap Presensi')
@section('page_title', 'Rekap Presensi')
@section('page_subtitle', 'Rekapitulasi kehadiran harian, mingguan, dan bulanan')

@section('content')
<div class="card-clean p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-primary periode-tab-btn" data-periode="harian">Harian</button>
            <button type="button" class="btn btn-outline-primary periode-tab-btn" data-periode="mingguan">Mingguan</button>
            <button type="button" class="btn btn-outline-primary periode-tab-btn" data-periode="bulanan">Bulanan</button>
        </div>

        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" id="recapTanggal" class="form-control form-control-sm" style="width:auto;">
            <select id="recapBulan" class="form-select form-select-sm d-none" style="width:auto;"></select>
            <input type="number" id="recapTahun" class="form-control form-control-sm d-none" style="width:90px;" min="2020" max="2035">
            <select id="recapDivisi" class="form-select form-select-sm" style="width:auto;">
                <option value="">Semua Divisi</option>
            </select>
            <button type="button" class="btn btn-primary btn-sm" onclick="loadRecap()">Tampilkan</button>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 small">
        <span class="badge bg-light text-dark border" id="recapPeriodeLabel">Periode: -</span>
        <span class="pill-badge pill-hadir">Hadir: <span id="rHadir">0</span></span>
        <span class="pill-badge pill-terlambat">Terlambat: <span id="rTerlambat">0</span></span>
        <span class="pill-badge pill-izin">Izin/Sakit/Cuti: <span id="rIzin">0</span></span>
        <span class="pill-badge pill-alfa">Alfa: <span id="rAlfa">0</span></span>
    </div>
</div>

<div class="card-clean p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Divisi</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="recapTableBody">
                <tr><td colspan="6" class="text-center text-muted py-4">Memuat rekap presensi...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentPeriode = 'harian';
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const nowDate = new Date();
    const pad2 = n => String(n).padStart(2, '0');

    document.getElementById('recapTanggal').value =
        nowDate.getFullYear() + '-' + pad2(nowDate.getMonth() + 1) + '-' + pad2(nowDate.getDate());
    document.getElementById('recapBulan').innerHTML = months.map((m, i) =>
        `<option value="${i+1}" ${i === nowDate.getMonth() ? 'selected' : ''}>${m}</option>`
    ).join('');
    document.getElementById('recapTahun').value = nowDate.getFullYear();

    function syncFilterInputs() {
        const isBulanan = currentPeriode === 'bulanan';
        document.getElementById('recapTanggal').classList.toggle('d-none', isBulanan);
        document.getElementById('recapBulan').classList.toggle('d-none', !isBulanan);
        document.getElementById('recapTahun').classList.toggle('d-none', !isBulanan);
    }

    async function loadDivisionsDropdown() {
        try {
            const res = await window.siprakaFetch('/api/admin/employees');
            const divs = [...new Set((res?.data || []).map(e => e.divisi).filter(Boolean))].sort();
            document.getElementById('recapDivisi').innerHTML = '<option value="">Semua Divisi</option>' +
                divs.map(d => `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`).join('');
        } catch (e) {}
    }

    async function loadRecap() {
        const params = new URLSearchParams({ periode: currentPeriode });
        if (currentPeriode === 'bulanan') {
            params.set('bulan', document.getElementById('recapBulan').value);
            params.set('tahun', document.getElementById('recapTahun').value);
        } else {
            params.set('tanggal', document.getElementById('recapTanggal').value);
        }
        const div = document.getElementById('recapDivisi').value;
        if (div) params.set('divisi', div);

        const tbody = document.getElementById('recapTableBody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Memuat data...</td></tr>';
        try {
            const res = await window.siprakaFetch(`/api/admin/reports?${params.toString()}`);
            const d = res?.data || {};
            const r = d.ringkasan || {};
            document.getElementById('recapPeriodeLabel').textContent = `Periode: ${d.periode_label || '-'}`;
            document.getElementById('rHadir').textContent = r.hadir ?? 0;
            document.getElementById('rTerlambat').textContent = r.terlambat ?? 0;
            document.getElementById('rIzin').textContent = (r.izin ?? 0) + (r.sakit ?? 0) + (r.cuti ?? 0);
            document.getElementById('rAlfa').textContent = r.alfa ?? 0;

            const rows = d.records || [];
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data presensi pada periode ini.</td></tr>';
                return;
            }
            tbody.innerHTML = rows.map(row => `<tr>
                <td>${formatDateID(row.tanggal)}</td>
                <td class="fw-semibold">${escapeHtml(row.employee?.nama_lengkap)}</td>
                <td class="text-muted">${escapeHtml(row.employee?.divisi)}</td>
                <td>${formatTimeShort(row.jam_masuk)}</td>
                <td>${formatTimeShort(row.jam_pulang)}</td>
                <td>${statusBadge(row.status)}</td>
            </tr>`).join('');
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    document.querySelectorAll('.periode-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.periode-tab-btn').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
            currentPeriode = btn.dataset.periode;
            syncFilterInputs();
            loadRecap();
        });
    });

    ['recapTanggal', 'recapBulan', 'recapTahun', 'recapDivisi'].forEach(id => {
        document.getElementById(id).addEventListener('change', loadRecap);
    });

    window.initAdminPage = async function() {
        syncFilterInputs();
        await loadDivisionsDropdown();
        loadRecap();
    };
</script>
@endpush