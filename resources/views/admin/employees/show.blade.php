@extends('layouts.admin')

@section('title', 'Detail Karyawan')
@section('page_title', 'Detail & Performa Karyawan')
@section('page_subtitle', 'Biodata lengkap, statistik kehadiran, dan bukti selfie presensi')

@section('content')
<div class="mb-3">
    <a href="/admin/employees" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Karyawan</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-clean p-4 text-center">
            <img id="empPhoto" src="" alt="Foto Profil" class="rounded-circle object-fit-cover mb-3 d-none mx-auto" style="width:96px;height:96px;">
            <div id="empInitials" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-2 mx-auto mb-3" style="width:96px;height:96px;">-</div>
            <h5 id="dNama" class="fw-bold mb-1">Memuat...</h5>
            <div id="dRoleBadge" class="mb-2"></div>
            <p class="text-muted small mb-3"><span id="dJabatan">-</span> · <span id="dDivisi">-</span></p>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><span class="text-muted d-block">NIP</span><strong id="dNip">-</strong></div>
                <div class="mb-2"><span class="text-muted d-block">Email</span><strong id="dEmail">-</strong></div>
                <div class="mb-2"><span class="text-muted d-block">No. HP</span><strong id="dNoHp">-</strong></div>
                <div><span class="text-muted d-block">Alamat</span><strong id="dAlamat">-</strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><small class="text-muted">Hadir</small><h4 id="sumHadir" class="fw-bold text-success mb-0">0</h4></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><small class="text-muted">Terlambat</small><h4 id="sumTerlambat" class="fw-bold text-warning mb-0">0</h4></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><small class="text-muted">Izin/Sakit/Cuti</small><h4 id="sumIzin" class="fw-bold text-primary mb-0">0</h4></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><small class="text-muted">Alfa</small><h4 id="sumAlfa" class="fw-bold text-danger mb-0">0</h4></div></div>
        </div>

        <div class="card-clean p-3">
            <h6 class="fw-bold mb-3">Riwayat Presensi Karyawan</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                            <th>Bukti Selfie</th>
                        </tr>
                    </thead>
                    <tbody id="empAttendanceBody">
                        <tr><td colspan="5" class="text-center text-muted py-4">Memuat riwayat...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto Selfie -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="photoModalTitle">Bukti Selfie Presensi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="photoPreviewImg" src="" alt="Selfie" class="img-fluid rounded-3 mb-2">
                <div id="photoCoords" class="small text-muted"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const employeeId = @json($id);

    function showSelfie(url, title, lat, lng) {
        const fullUrl = url.startsWith('http') ? url : `/storage/${url.replace(/^\/?storage\//, '')}`;
        document.getElementById('photoModalTitle').textContent = title;
        document.getElementById('photoPreviewImg').src = fullUrl;
        document.getElementById('photoCoords').innerHTML = (lat && lng)
            ? `Koordinat: ${lat}, ${lng} · <a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank">Buka Maps</a>`
            : 'Koordinat tidak tersedia';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('photoModal')).show();
    }

    async function loadDetail() {
        try {
            const res = await window.siprakaFetch(`/api/admin/employees/${employeeId}`);
            const d = res?.data || {};
            const emp = d.employee || d;

            const nama = emp.nama_lengkap || '-';
            document.getElementById('dNama').textContent = nama;
            document.getElementById('dNip').textContent = emp.nip || '-';
            document.getElementById('dEmail').textContent = emp.user?.email || emp.email || '-';
            document.getElementById('dJabatan').textContent = emp.jabatan || '-';
            document.getElementById('dDivisi').textContent = emp.divisi || '-';
            document.getElementById('dNoHp').textContent = emp.no_hp || '-';
            document.getElementById('dAlamat').textContent = emp.alamat || '-';
            document.getElementById('dRoleBadge').innerHTML = statusBadge(emp.user?.role || emp.role || 'karyawan');

            if (emp.foto_profil) {
                const img = document.getElementById('empPhoto');
                img.src = emp.foto_profil.startsWith('http') ? emp.foto_profil : `/storage/${emp.foto_profil.replace(/^\/?storage\//, '')}`;
                img.classList.remove('d-none');
                document.getElementById('empInitials').classList.add('d-none');
            } else {
                document.getElementById('empInitials').textContent = nama.substring(0, 2).toUpperCase();
            }

            const attendances = d.attendances || emp.attendances || [];
            const stats = d.statistics || d.summary || {
                hadir: attendances.filter(a => a.status === 'hadir').length,
                terlambat: attendances.filter(a => a.status === 'terlambat').length,
                izin: attendances.filter(a => ['izin','sakit','cuti'].includes(a.status)).length,
                alfa: attendances.filter(a => a.status === 'alfa').length
            };
            document.getElementById('sumHadir').textContent = stats.hadir ?? 0;
            document.getElementById('sumTerlambat').textContent = stats.terlambat ?? 0;
            document.getElementById('sumIzin').textContent = stats.izin ?? 0;
            document.getElementById('sumAlfa').textContent = stats.alfa ?? 0;

            const tbody = document.getElementById('empAttendanceBody');
            if (!attendances.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada catatan presensi.</td></tr>';
            } else {
                tbody.innerHTML = attendances.map(a => `<tr>
                    <td>${escapeHtml(a.tanggal)}</td>
                    <td>${escapeHtml(a.jam_masuk || '-')}</td>
                    <td>${escapeHtml(a.jam_pulang || '-')}</td>
                    <td>${statusBadge(a.status)}</td>
                    <td>
                        ${a.foto_masuk ? `<button class="btn btn-xs btn-sm btn-outline-primary py-0 px-2 me-1" onclick="showSelfie('${escapeHtml(a.foto_masuk)}','Selfie Masuk (${escapeHtml(a.tanggal)})','${a.lat_masuk||''}','${a.long_masuk||''}')">Masuk</button>` : ''}
                        ${a.foto_pulang ? `<button class="btn btn-xs btn-sm btn-outline-secondary py-0 px-2" onclick="showSelfie('${escapeHtml(a.foto_pulang)}','Selfie Pulang (${escapeHtml(a.tanggal)})','${a.lat_pulang||''}','${a.long_pulang||''}')">Pulang</button>` : ''}
                        ${(!a.foto_masuk && !a.foto_pulang) ? '<span class="text-muted">-</span>' : ''}
                    </td>
                </tr>`).join('');
            }
        } catch (err) {
            Swal.fire('Gagal Memuat Detail', err.message, 'error');
        }
    }

    window.initAdminPage = loadDetail;
</script>
@endpush