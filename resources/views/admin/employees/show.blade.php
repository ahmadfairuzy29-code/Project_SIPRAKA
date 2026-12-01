@extends('layouts.admin')

@section('title', 'Detail Karyawan')
@section('page_title', 'Detail Karyawan')
@section('page_subtitle', 'Biodata dan riwayat kehadiran bulan ini')

@section('content')
<div class="mb-3">
    <a href="/admin/employees" class="text-decoration-none small fw-semibold text-primary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Karyawan
    </a>
</div>

<div class="row g-4">
    <!-- Biodata Kiri -->
    <div class="col-lg-4">
        <div class="card-clean p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img id="empPhoto" src="" alt="Foto" class="rounded-circle object-fit-cover d-none" style="width:64px;height:64px;">
                <div id="empInitials" class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-4" style="width:64px;height:64px;">--</div>
                <div>
                    <h6 id="dNama" class="fw-bold mb-0">Memuat...</h6>
                    <div id="dJabatan" class="text-muted small">-</div>
                    <div id="dRoleBadge" class="mt-1"></div>
                </div>
            </div>
            <hr class="my-3">
            <div class="small d-flex flex-column gap-2">
                <div><span class="text-muted d-block">NIP</span><strong id="dNip">-</strong></div>
                <div><span class="text-muted d-block">Email</span><strong id="dEmail">-</strong></div>
                <div><span class="text-muted d-block">Divisi</span><strong id="dDivisi">-</strong></div>
                <div><span class="text-muted d-block">No. HP</span><strong id="dNoHp">-</strong></div>
                <div><span class="text-muted d-block">Alamat</span><strong id="dAlamat">-</strong></div>
            </div>
        </div>
    </div>

    <!-- Statistik & Riwayat Kanan -->
    <div class="col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><h3 id="sumHadir" class="fw-bold mb-0" style="color:#16A34A;">0</h3><small class="text-muted">Hadir</small></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><h3 id="sumTerlambat" class="fw-bold mb-0" style="color:#D97706;">0</h3><small class="text-muted">Terlambat</small></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><h3 id="sumIzin" class="fw-bold mb-0" style="color:#2563EB;">0</h3><small class="text-muted">Izin</small></div></div>
            <div class="col-6 col-md-3"><div class="card-clean p-3 text-center"><h3 id="sumAlfa" class="fw-bold mb-0" style="color:#DC2626;">0</h3><small class="text-muted">Alfa</small></div></div>
        </div>

        <div class="card-clean p-4">
            <h6 class="fw-bold mb-3">Riwayat Kehadiran Bulan Ini</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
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
        <div class="modal-content rounded-4 border-0 shadow">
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
        document.getElementById('photoModalTitle').textContent = title;
        document.getElementById('photoPreviewImg').src = url;
        document.getElementById('photoCoords').innerHTML = (lat && lng)
            ? `Koordinat: ${lat}, ${lng} · <a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank">Buka Google Maps</a>`
            : 'Koordinat tidak tersedia';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('photoModal')).show();
    }

    async function loadDetail() {
        try {
            const res = await window.siprakaFetch(`/api/admin/employees/${employeeId}`);
            const d = res?.data || {};
            const emp = d.employee || {};

            const nama = emp.nama_lengkap || '-';
            document.getElementById('pageHeadingSubtitle').textContent = `${nama} · ${emp.nip || '-'}`;
            document.getElementById('dNama').textContent = nama;
            document.getElementById('dNip').textContent = emp.nip || '-';
            document.getElementById('dEmail').textContent = emp.user?.email || '-';
            document.getElementById('dJabatan').textContent = emp.jabatan || '-';
            document.getElementById('dDivisi').textContent = emp.divisi || '-';
            document.getElementById('dNoHp').textContent = emp.no_hp || '-';
            document.getElementById('dAlamat').textContent = emp.alamat || '-';
            document.getElementById('dRoleBadge').innerHTML = statusBadge(emp.user?.role || 'karyawan');

            if (emp.foto_profil_url) {
                const img = document.getElementById('empPhoto');
                img.src = emp.foto_profil_url;
                img.classList.remove('d-none');
                document.getElementById('empInitials').classList.add('d-none');
            } else {
                const initials = nama.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                document.getElementById('empInitials').textContent = initials;
            }

            // Sinkron 100% dengan key JSON EmployeeController@show
            const stats = d.statistik_bulan_ini || {};
            document.getElementById('sumHadir').textContent = stats.hadir ?? 0;
            document.getElementById('sumTerlambat').textContent = stats.terlambat ?? 0;
            document.getElementById('sumIzin').textContent = stats.izin_sakit_cuti ?? 0;
            document.getElementById('sumAlfa').textContent = stats.alfa ?? 0;

            const attendances = d.riwayat_terbaru || [];
            const tbody = document.getElementById('empAttendanceBody');
            if (!attendances.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada catatan presensi bulan ini.</td></tr>';
            } else {
                tbody.innerHTML = attendances.map(a => `<tr>
                    <td class="fw-medium">${formatDateID(a.tanggal)}</td>
                    <td>${formatTimeShort(a.jam_masuk)}</td>
                    <td>${formatTimeShort(a.jam_pulang)}</td>
                    <td>${statusBadge(a.status)}</td>
                    <td>
                        ${a.foto_masuk_url ? `<button class="btn btn-sm btn-outline-primary py-0 px-2 me-1" onclick="showSelfie('${a.foto_masuk_url}','Selfie Masuk (${formatDateID(a.tanggal)})','${a.lat_masuk||''}','${a.long_masuk||''}')">Masuk</button>` : ''}
                        ${a.foto_pulang_url ? `<button class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="showSelfie('${a.foto_pulang_url}','Selfie Pulang (${formatDateID(a.tanggal)})','${a.lat_pulang||''}','${a.long_pulang||''}')">Pulang</button>` : ''}
                        ${(!a.foto_masuk_url && !a.foto_pulang_url) ? '<span class="text-muted">-</span>' : ''}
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