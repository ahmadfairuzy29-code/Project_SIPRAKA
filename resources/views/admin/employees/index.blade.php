@extends('layouts.admin')

@section('title', 'Data Karyawan')
@section('page_title', 'Data Karyawan')
@section('page_subtitle', 'Kelola akun karyawan dan manager')

@section('page_actions')
<button type="button" class="btn btn-primary btn-sm admin-only d-none fw-medium" onclick="openCreateModal()">
    <i class="bi bi-plus-lg me-1"></i>Tambah Akun
</button>
@endsection

@section('content')
<div class="card-clean p-4">
    <div class="row g-2 align-items-center mb-3">
        <div class="col-md-6">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Karyawan</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control" placeholder="Ketik NIP atau nama">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Divisi</label>
            <select id="filterDivisi" class="form-select form-select-sm">
                <option value="">Semua Divisi</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Role</label>
            <select id="filterRole" class="form-select form-select-sm">
                <option value="">Semua Role</option>
                <option value="karyawan">Karyawan</option>
                <option value="manager">Manager</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Divisi</th>
                    <th>Role</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="employeesTableBody">
                <tr><td colspan="6" class="text-center text-muted py-4">Memuat data karyawan...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Akun (Khusus Admin) -->
<div class="modal fade" id="employeeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="employeeModalTitle">Tambah Akun Baru</h5>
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
                            <label class="form-label small fw-semibold">Role *</label>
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
                <div class="modal-footer bg-light rounded-bottom-4">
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
        if (window.getSiprakaRole() === 'manager') {
            document.getElementById('pageHeadingSubtitle').textContent = 'Data karyawan hanya lihat';
        }
        try {
            const res = await window.siprakaFetch('/api/admin/employees');
            allEmployees = Array.isArray(res?.data) ? res.data : [];
            populateDivisions();
            renderEmployees();

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('create') === '1' && window.getSiprakaRole() === 'admin') {
                openCreateModal();
                window.history.replaceState({}, '', '/admin/employees');
            }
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
        const roleFilter = document.getElementById('filterRole').value;
        const isAdmin = window.getSiprakaRole() === 'admin';

        const filtered = allEmployees.filter(emp => {
            const email = (emp.user?.email || '').toLowerCase();
            const role = emp.user?.role || 'karyawan';
            const matchQ = !q || (emp.nama_lengkap || '').toLowerCase().includes(q) || (emp.nip || '').toLowerCase().includes(q) || email.includes(q);
            const matchDiv = !div || emp.divisi === div;
            const matchRole = !roleFilter || role === roleFilter;
            return matchQ && matchDiv && matchRole;
        });

        const tbody = document.getElementById('employeesTableBody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data karyawan.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map(emp => {
            const role = emp.user?.role || 'karyawan';
            const isActive = emp.user?.is_active ?? true;
            return `<tr>
                <td class="fw-medium text-muted">${escapeHtml(emp.nip)}</td>
                <td>
                    <div class="fw-semibold">${escapeHtml(emp.nama_lengkap)} ${!isActive ? '<span class="badge bg-secondary-subtle text-secondary ms-1">Nonaktif</span>' : ''}</div>
                    <small class="text-muted">${escapeHtml(emp.user?.email)}</small>
                </td>
                <td>${escapeHtml(emp.jabatan)}</td>
                <td>${escapeHtml(emp.divisi)}</td>
                <td>${statusBadge(role)}</td>
                <td class="text-end text-nowrap">
                    <a href="/admin/employees/${emp.id}" class="btn btn-sm btn-light border text-primary fw-medium">Lihat</a>
                    ${isAdmin ? `
                        <button type="button" class="btn btn-sm btn-light border text-warning-emphasis fw-medium" onclick="openEditModal(${emp.id})">Edit</button>
                        <button type="button" class="btn btn-sm btn-light border text-danger fw-medium" onclick="deleteEmployeeById(${emp.id})">Hapus</button>
                    ` : ''}
                </td>
            </tr>`;
        }).join('');
    }

    function openCreateModal() {
        document.getElementById('employeeForm').reset();
        document.getElementById('empId').value = '';
        document.getElementById('employeeModalTitle').textContent = 'Tambah Akun Baru';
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
        document.getElementById('empEmail').value = emp.user?.email || '';
        document.getElementById('empPassword').value = '';
        document.getElementById('empPassword').required = false;
        document.getElementById('passHint').textContent = '(kosongkan jika tidak diubah)';
        document.getElementById('empRole').value = emp.user?.role || 'karyawan';
        document.getElementById('empJabatan').value = emp.jabatan || '';
        document.getElementById('empDivisi').value = emp.divisi || '';
        document.getElementById('empNoHp').value = emp.no_hp || '';
        document.getElementById('empAlamat').value = emp.alamat || '';
        document.getElementById('empActive').value = (emp.user?.is_active ?? true) ? '1' : '0';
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
            Swal.fire('Berhasil', res.message || 'Data karyawan tersimpan.', 'success');
            loadEmployees();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    async function deleteEmployeeById(id) {
        const emp = allEmployees.find(e => e.id === id);
        if (!emp) return;
        const conf = await Swal.fire({
            title: `Hapus ${emp.nama_lengkap}?`,
            text: 'Akun login dan biodata karyawan ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#DC2626'
        });
        if (!conf.isConfirmed) return;
        try {
            const res = await window.siprakaFetch(`/api/admin/employees/${id}`, { method: 'DELETE' });
            Swal.fire('Terhapus', res.message || 'Akun berhasil dihapus.', 'success');
            loadEmployees();
        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        }
    }

    document.getElementById('searchInput').addEventListener('input', renderEmployees);
    document.getElementById('filterDivisi').addEventListener('change', renderEmployees);
    document.getElementById('filterRole').addEventListener('change', renderEmployees);
    window.initAdminPage = loadEmployees;
</script>
@endpush