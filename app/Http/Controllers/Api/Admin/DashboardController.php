<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /api/admin/dashboard
     * Ringkasan statistik kehadiran hari ini (Hadir, Terlambat, Izin, Alfa),
     * daftar pengajuan izin menunggu, & aktivitas presensi terbaru.
     */
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();

        // Total karyawan aktif (role = 'karyawan' dan is_active = true)
        $totalKaryawan = Employee::whereHas('user', function ($q) {
            $q->where('role', 'karyawan')->where('is_active', true);
        })->count();

        $attendancesToday = Attendance::with('employee.user')
            ->whereDate('tanggal', $today)
            ->get();

        $hadir = $attendancesToday->where('status', 'hadir')->count();
        $terlambat = $attendancesToday->where('status', 'terlambat')->count();
        $izin = $attendancesToday->whereIn('status', ['izin', 'sakit', 'cuti'])->count();
        $alfaExplicit = $attendancesToday->where('status', 'alfa')->count();

        // Hitung karyawan yang belum memiliki catatan presensi sama sekali hari ini sebagai Alfa
        $sudahTercatat = $hadir + $terlambat + $izin + $alfaExplicit;
        $alfa = max($alfaExplicit, $totalKaryawan - ($hadir + $terlambat + $izin));

        $pendingLeaves = LeaveRequest::with('employee')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentAttendances = Attendance::with('employee')
            ->whereDate('tanggal', $today)
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data ringkasan dashboard berhasil dimuat.',
            'data' => [
                'tanggal' => $today,
                'total_karyawan' => $totalKaryawan,
                'statistik' => [
                    'hadir' => $hadir,
                    'terlambat' => $terlambat,
                    'izin' => $izin,
                    'alfa' => $alfa,
                ],
                'pending_leaves_count' => LeaveRequest::where('status', 'menunggu')->count(),
                'pending_leaves' => $pendingLeaves,
                'recent_attendances' => $recentAttendances,
            ]
        ], 200);
    }
}