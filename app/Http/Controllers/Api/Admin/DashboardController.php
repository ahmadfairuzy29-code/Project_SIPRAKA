<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\OfficeSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();

        // Karyawan dan Manager aktif sama-sama wajib presensi
        $totalWajibAbsen = Employee::whereHas('user', function ($q) {
            $q->whereIn('role', ['karyawan', 'manager'])->where('is_active', true);
        })->count();

        $attendancesToday = Attendance::with('employee.user')
            ->whereDate('tanggal', $today)
            ->whereHas('employee.user', function ($q) {
                $q->whereIn('role', ['karyawan', 'manager'])->where('is_active', true);
            })
            ->get();

        $hadir = $attendancesToday->where('status', 'hadir')->count();
        $terlambat = $attendancesToday->where('status', 'terlambat')->count();
        $izin = $attendancesToday->whereIn('status', ['izin', 'sakit', 'cuti'])->count();
        $alfaExplicit = $attendancesToday->where('status', 'alfa')->count();

        $belumAbsen = max(0, $totalWajibAbsen - ($hadir + $terlambat + $izin));
        $alfa = max($alfaExplicit, $belumAbsen);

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
                'total_karyawan' => $totalWajibAbsen,
                'statistik' => [
                    'hadir' => $hadir,
                    'terlambat' => $terlambat,
                    'izin' => $izin,
                    'alfa' => $alfa,
                ],
                'office_setting' => OfficeSetting::first(),
                'pending_leaves_count' => LeaveRequest::where('status', 'menunggu')->count(),
                'pending_leaves' => $pendingLeaves,
                'recent_attendances' => $recentAttendances,
            ]
        ], 200);
    }
}