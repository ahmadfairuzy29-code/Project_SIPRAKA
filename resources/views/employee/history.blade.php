@extends('layouts.employee')

@section('title', 'Riwayat Presensi')

@section('content')
<h5 class="fw-bold mb-3">Riwayat Presensi</h5>

<!-- Filter Bulan & Tahun + Status Pills (Sesuai Figma) -->
<div class="emp-card p-3 mb-3">
    <div class="row g-2 mb-3">
        <div class="col-7">
            <select id="histBulan" class="form-select form-select-sm"></select>
        </div>
        <div class="col-5">
            <input type="number" id="histTahun" class="form-control form-control-sm" min="2020" max="2035">
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-sm btn-primary hist-filter-btn" data-status="">Semua</button>
        <button type="button" class="btn btn-sm btn-outline-primary hist-filter-btn" data-status="hadir">Hadir</button>
        <button type="button" class="btn btn-sm btn-outline-primary hist-filter-btn" data-status="terlambat">Terlambat</button>
        <button type="button" class="btn btn-sm btn-outline-primary hist-filter-btn" data-status="izin_group">Izin</button>
    </div>
</div>

<div id="historyList" class="d-flex flex-column gap-2">
    <div class="emp-card p-4 text-center text-muted small">Memuat riwayat presensi...</div>
</div>
@endsection

@push('scripts')
<script>
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const now = new Date();
    let historyItems = [];
    let statusFilter = '';

    document.getElementById('histBulan').innerHTML = months.map((m, i) =>
        `<option value="${i+1}" ${i === now.getMonth() ? 'selected' : ''}>${m}</option>`
    ).join('');
    document.getElementById('histTahun').value = now.getFullYear();

    async function loadHistory() {
        const b = document.getElementById('histBulan').value;
        const t = document.getElementById('histTahun').value;
        const box = document.getElementById('historyList');
        box.innerHTML = '<div class="emp-card p-4 text-center text-muted small">Memuat...</div>';
        try {
            const res = await window.siprakaFetch(`/api/attendance/history?bulan=${b}&tahun=${t}`);
            historyItems = Array.isArray(res?.data) ? res.data : [];
            renderHistory();
        } catch (err) {
            box.innerHTML = `<div class="emp-card p-4 text-center text-danger small">${escapeHtml(err.message)}</div>`;
        }
    }

    function renderHistory() {
        const list = historyItems.filter(item => {
            if (!statusFilter) return true;
            if (statusFilter === 'izin_group') return ['izin','sakit','cuti'].includes(item.status);
            return item.status === statusFilter;
        });

        const box = document.getElementById('historyList');
        if (!list.length) {
            box.innerHTML = '<div class="emp-card p-4 text-center text-muted small">Belum ada riwayat presensi di bulan ini.</div>';
            return;
        }

        box.innerHTML = list.map(a => `
            <a href="/employee/history/${a.id}" class="emp-card p-3 text-decoration-none text-dark d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold small">${formatDateID(a.tanggal, true)}</div>
                    <div class="text-muted" style="font-size:0.78rem;">
                        ${['izin','sakit','cuti'].includes(a.status)
                            ? `Keterangan: ${escapeHtml(a.status)}`
                            : `Masuk ${formatTimeShort(a.jam_masuk)} · Pulang ${formatTimeShort(a.jam_pulang)}`}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    ${statusBadge(a.status)}
                    <i class="bi bi-chevron-right text-muted small"></i>
                </div>
            </a>
        `).join('');
    }

    document.getElementById('histBulan').addEventListener('change', loadHistory);
    document.getElementById('histTahun').addEventListener('change', loadHistory);
    document.querySelectorAll('.hist-filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.hist-filter-btn').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
            statusFilter = btn.dataset.status;
            renderHistory();
        });
    });

    window.initEmployeePage = loadHistory;
</script>
@endpush