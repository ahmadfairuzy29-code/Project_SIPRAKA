<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * GET /api/admin/employees
     * Mengambil daftar seluruh karyawan & divisi (Akses: Admin & Manager).
     */
    public function index(Request $request)
    {
        $query = Employee::with(['user:id,email,role,is_active']);

        if ($request->filled('divisi')) {
            $query->where('divisi', $request->query('divisi'));
        }

        if ($request->filled('role')) {
            $role = $request->query('role');
            $query->whereHas('user', fn($q) => $q->where('role', $role));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('nama_lengkap', 'asc')->get()->map(function ($emp) {
            $emp->foto_profil_url = $emp->foto_profil ? asset('storage/' . $emp->foto_profil) : null;
            return $emp;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar karyawan berhasil diambil.',
            'data' => $employees
        ], 200);
    }

    /**
     * GET /api/admin/employees/{id}
     * Mengambil detail biodata karyawan & statistik kehadirannya (Akses: Admin & Manager).
     */
    public function show($id)
    {
        $employee = Employee::with(['user:id,email,role,is_active'])->find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $presensiBulanIni = Attendance::where('employee_id', $employee->id)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->orderBy('tanggal', 'desc')
            ->get();

        $statistikBulanIni = [
            'hadir' => $presensiBulanIni->where('status', 'hadir')->count(),
            'terlambat' => $presensiBulanIni->where('status', 'terlambat')->count(),
            'izin_sakit_cuti' => $presensiBulanIni->whereIn('status', ['izin', 'sakit', 'cuti'])->count(),
            'alfa' => $presensiBulanIni->where('status', 'alfa')->count(),
        ];

        $employee->foto_profil_url = $employee->foto_profil ? asset('storage/' . $employee->foto_profil) : null;

        return response()->json([
            'status' => 'success',
            'message' => 'Detail biodata dan performa karyawan berhasil diambil.',
            'data' => [
                'employee' => $employee,
                'statistik_bulan_ini' => $statistikBulanIni,
                'riwayat_terbaru' => $presensiBulanIni->take(15)->values(),
            ]
        ], 200);
    }

    /**
     * POST /api/admin/employees
     * Menambahkan karyawan/manager/admin baru beserta akun login (Khusus Admin).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:karyawan,manager,admin',
            'nip' => 'required|string|max:50|unique:employees,nip',
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'divisi' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $employee = DB::transaction(function () use ($request) {
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => true,
            ]);

            $emp = Employee::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'nama_lengkap' => $request->nama_lengkap,
                'jabatan' => $request->jabatan,
                'divisi' => $request->divisi,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            return $emp->load('user:id,email,role,is_active');
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Akun dan biodata pengguna baru berhasil ditambahkan.',
            'data' => $employee
        ], 200);
    }

    /**
     * PUT /api/admin/employees/{id}
     * Memperbarui jabatan, divisi, role, status aktif, atau biodata karyawan (Khusus Admin).
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::with('user')->find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($employee->user_id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:karyawan,manager,admin',
            'is_active' => 'nullable|boolean',
            'nip' => ['required', 'string', 'max:50', Rule::unique('employees', 'nip')->ignore($employee->id)],
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'divisi' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        DB::transaction(function () use ($request, $employee) {
            $userData = [
                'email' => $request->email,
                'role' => $request->role,
            ];

            if ($request->has('is_active')) {
                $userData['is_active'] = (bool) $request->is_active;
            }

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $employee->user->update($userData);

            $employee->update([
                'nip' => $request->nip,
                'nama_lengkap' => $request->nama_lengkap,
                'jabatan' => $request->jabatan,
                'divisi' => $request->divisi,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Data karyawan berhasil diperbarui.',
            'data' => $employee->fresh()->load('user:id,email,role,is_active')
        ], 200);
    }

    /**
     * DELETE /api/admin/employees/{id}
     * Menghapus akun karyawan/manager (Khusus Admin).
     */
    public function destroy(Request $request, $id)
    {
        $employee = Employee::with('user')->find($id);

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        if ($employee->user_id === $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.',
                'data' => null
            ], 422);
        }

        DB::transaction(function () use ($employee) {
            $user = $employee->user;
            $employee->delete();
            if ($user) {
                $user->tokens()->delete();
                $user->delete();
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Akun dan data karyawan berhasil dihapus.',
            'data' => null
        ], 200);
    }
}