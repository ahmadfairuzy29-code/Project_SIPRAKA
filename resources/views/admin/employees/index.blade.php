@extends('layouts.admin')

@section('title', 'Data Karyawan')
@section('page_title', 'Data Karyawan & Akun')
@section('page_subtitle', 'Daftar seluruh pengguna sistem (Admin: Full CRUD · Manager: Read-Only)')

@section('content')
<div class="card-clean p-3">
    <div class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari NIP, nama, atau email...">
            </div>
        </div>
        <div class="col-md-3">
            <select id="filterDivisi" class="form-select form-select-sm">
                <option value="">Semua Divisi</option>
            </select>
        </div>
        <div class="col-md-4 text-md-end">
            <button type="button" class="btn btn-primary btn-sm admin-only d-none" onclick="openCreateModal()">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Pengguna / Karyawan
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIP</th>
                    <th>Nama &amp; Email</th>
                    <th>Jabatan &amp; Divisi</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="employeesTableBody">
                <tr><td colspan="6" class="text-center text-muted py-4">Memuat data karyawan...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Karyawan (Khusus Admin) -->
<div class="modal fade" id="employeeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="employeeModalTitle">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="employeeForm">
                <div class="modal-body">
                    <input type="hidden" id="empId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap *</label>
                            <input type="text" id="empNama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIP *</label>
                            <input type="text" id="empNip" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" id="empEmail" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password <small id="passHint" class="text-muted">(wajib saat tambah)</small></label>
                            <input type="password" id="empPassword" class="form-control" minlength="6">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Role Akses *</label>
                            <select id="empRole" class="form-select" required>
                                <option value="karyawan">Karyawan</option>
                                <option value="manager">Manager</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jabatan *</label>
                            <input type="text" id="empJabatan" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Divisi *</label>
                            <input type="text" id="empDivisi" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. HP</label>
                            <input type="text" id="empNoHp" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Akun</label>
                            <select id="empActive" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat</label>
                            <textarea id="empAlamat" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSaveEmployee" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let allEmployees = [];
    const empModalEl = document.getElementById('employeeModal');

    async function loadEmployees() {
        try {
            const res = await window.siprakaFetch('/api/admin/employees');
            allEmployees = Array.isArray(res?.data) ? res.data : (res?.data?.data || res?.data?.employees || []);
            populateDivisions();
            renderEmployees();
        } catch (err) {
            document.getElementById('employeesTableBody').innerHTML =
                `<tr><td colspan="6" class="text-center text-danger py-4">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    function populateDivisions() {
        const select = document.getElementById('filterDivisi');
        const current = select.value;
        const divisions = [...new Set(allEmployees.map(e => e.divisi).filter(Boolean))].sort();
        select.innerHTML = '<option value="">Semua Divisi</option>' +
            divisions.map(d => `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`).join('');
        select.value = current;
    }

    function renderEmployees() {
        const q = document.getElementById('searchInput').value.toLowerCase();
        const div = document.getElementById('filterDivisi').value;
        const isAdmin = window.getSiprakaRole() === 'admin';

        const filtered = allEmployees.filter(emp => {
            const email = (emp.user?.email || emp.email || '').toLowerCase();
            const matchQ = !q ||
                (emp.nama_lengkap || '').toLowerCase().includes(q) ||
                (emp.nip || '').toLowerCase().includes(q) ||
                email.includes(q);
            const matchDiv = !div || emp.divisi === div;
            return matchQ && matchDiv;
        });

        const tbody = document.getElementById('employeesTableBody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data karyawan yang sesuai.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map(emp => {
            const email = emp.user?.email || emp.email || '-';
            const role = emp.user?.role || emp.role || 'karyawan';
            const isActive = (emp.user?.is_active ?? emp.is_active ?? true);
            const activeBadge = isActive
                ? '<span class="badge bg-success-subtle text-success">Aktif</span>'
                : '<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>';

            return `<tr>
                <td class="fw-semibold">${escapeHtml(emp.nip)}</td>
                <td>
                    <div class="fw-semibold">${escapeHtml(emp.nama_lengkap)}</div>
                    <small class="text-muted">${escapeHtml(email)}</small>
                </td>
                <td>
                    <div>${escapeHtml(emp.jabatan)}</div>
                    <small class="text-muted">${escapeHtml(emp.divisi)}</small>
                </td>
                <td>${statusBadge(role)}</td>
                <td>${activeBadge}</td>
                <td class="text-end text-nowrap">
                    <a href="/admin/employees/${emp.id}" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    ${isAdmin ? `
                        <button class="btn btn-sm btn-outline-warning" onclick="openEditModal(${emp.id})" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteEmployee(${emp.id}, '${escapeHtml(emp.nama_lengkap)}')" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    ` : ''}
                </td>
            </tr>`;
        }).join('');
    }

    function openCreateModal() {
        document.getElementById('employeeForm').reset();
        document.getElementById('empId').value = '';
        document.getElementById('employeeModalTitle').textContent = 'Tambah Pengguna / Karyawan Baru';
        document.getElementById('empPassword').required = true;
        document.getElementById('passHint').textContent = '(wajib saat tambah)';
        bootstrap.Modal.getOrCreateInstance(empModalEl).show();
    }

    function openEditModal(id) {
        const emp = allEmployees.find(e => e.id === id);
        if (!emp) return;
        document.getElementById('empId').value = emp.id;
        document.getElementById('empNama').value = emp.nama_lengkap || '';
        document.getElementById('empNip').value = emp.nip || '';
        document.getElementById('empEmail').value = emp.user?.email || emp.email || '';
        document.getElementById('empPassword').value = '';
        document.getElementById('empPassword').required = false;
        document.getElementById('passHint').textContent = '(kosongkan jika tidak diubah)';
        document.getElementById('empRole').value = emp.user?.role || emp.role || 'karyawan';
        document.getElementById('empJabatan').value = emp.jabatan || '';
        document.getElementById('empDivisi').value = emp.divisi || '';
        document.getElementById('empNoHp').value = emp.no_hp || '';
        document.getElementById('empAlamat').value = emp.alamat || '';
        document.getElementById('empActive').value = (emp.user?.is_active ?? emp.is_active ?? 1) ? '1' : '0';
        document.getElementById('employeeModalTitle').textContent = 'Edit Data Karyawan';
        bootstrap.Modal.getOrCreateInstance(empModalEl).show();
    }

    document.getElementById('employeeForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('empId').value;
        const payload = {
            nama_lengkap: document.getElementById('empNama').value.trim(),
            nip: document.getElementById('empNip').value.trim(),
            email: document.getElementById('empEmail').value.trim(),
            role: document.getElementById('empRole').value,
            jabatan: document.getElementById('empJabatan').value.trim(),
            divisi: document.getElementById('empDivisi').value.trim(),
            no_hp: document.getElementById('empNoHp').value.trim() || null,
            alamat: document.getElementById('empAlamat').value.trim() || null,
            is_active: document.getElementById('empActive').value === '1'
        };
        const pass = document.getElementById('empPassword').value;
        if (pass) payload.password = pass;

        const btn = document.getElementById('btnSaveEmployee');
        btn.disabled = true;
        try {
            const url = id ? `/api/admin/employees/${id}` : '/api/admin/employees';
            const method = id ? 'PUT' : 'POST';
            const res = await window.siprakaFetch(url, { method, body: JSON.stringify(payload) });
            bootstrap.Modal.getInstance(empModalEl).hide();
            Swal.fire('Berhasil', res.message || 'Data karyawan berhasil disimpan.', 'success');
            loadEmployees();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    async function deleteEmployee(id, name) {
        const conf = await Swal.fire({
            title: `Hapus ${name}?`,
            text: 'Akun dan data karyawan ini akan dihapus/dinonaktifkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#DC2626'
        });
        if (!conf.isConfirmed) return;
        try {
            const res = await window.siprakaFetch(`/api/admin/employees/${id}`, { method: 'DELETE' });
            Swal.fire('Berhasil', res.message || 'Data karyawan dihapus.', 'success');
            loadEmployees();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    document.getElementById('searchInput').addEventListener('input', renderEmployees);
    document.getElementById('filterDivisi').addEventListener('change', renderEmployees);
    window.initAdminPage = loadEmployees;
</script>
@endpush