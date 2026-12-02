<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Notification;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LeaveApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['employee.user', 'approver.employee']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $leaves = $query->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'disetujui' THEN 2 ELSE 3 END")
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->file_lampiran_url = $item->file_lampiran ? asset('storage/' . $item->file_lampiran) : null;
                return $item;
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar permohonan izin/sakit/cuti berhasil dimuat.',
            'data' => $leaves
        ], 200);
    }

    public function decide(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Keputusan persetujuan wajib dipilih.',
            'status.in' => 'Status keputusan harus bernilai disetujui atau ditolak.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $leave = LeaveRequest::with('employee.user')->find($id);

        if (!$leave) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pengajuan izin tidak ditemukan.',
                'data' => null
            ], 422);
        }

        if ($leave->employee && $leave->employee->user_id === $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak diperbolehkan menyetujui atau menolak pengajuan izin Anda sendiri.',
                'data' => null
            ], 403);
        }

        $applicantRole = $leave->employee->user->role ?? 'karyawan';
        if ($applicantRole === 'manager' && $request->user()->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan izin milik Manager hanya dapat diproses oleh Administrator.',
                'data' => null
            ], 403);
        }

        if ($leave->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => "Pengajuan ini sudah diproses sebelumnya dengan status '{$leave->status}'.",
                'data' => null
            ], 422);
        }

        DB::transaction(function () use ($request, $leave) {
            $leave->update([
                'status' => $request->status,
                'approved_by' => $request->user()->id,
                'catatan_admin' => $request->catatan_admin,
            ]);

            if ($request->status === 'disetujui') {
                $period = CarbonPeriod::create(
                    Carbon::parse($leave->tanggal_mulai),
                    Carbon::parse($leave->tanggal_selesai)
                );

                foreach ($period as $date) {
                    $dateStr = $date->toDateString();
                    $existing = Attendance::where('employee_id', $leave->employee_id)
                        ->whereDate('tanggal', $dateStr)
                        ->first();

                    if ($existing) {
                        $existing->update(['status' => $leave->jenis]);
                    } else {
                        Attendance::create([
                            'employee_id' => $leave->employee_id,
                            'tanggal' => $dateStr,
                            'status' => $leave->jenis,
                        ]);
                    }
                }
            }

            if ($leave->employee && $leave->employee->user_id) {
                $jenisLabel = ucfirst($leave->jenis);
                $statusLabel = $request->status === 'disetujui' ? 'DISETUJUI' : 'DITOLAK';
                $mulaiFmt = Carbon::parse($leave->tanggal_mulai)->format('d-m-Y');
                $selesaiFmt = Carbon::parse($leave->tanggal_selesai)->format('d-m-Y');
                $catatanTeks = $request->catatan_admin ? " Catatan: {$request->catatan_admin}" : '';

                Notification::create([
                    'user_id' => $leave->employee->user_id,
                    'judul' => "Pengajuan {$jenisLabel} {$statusLabel}",
                    'pesan' => "Permohonan {$leave->jenis} Anda untuk tanggal {$mulaiFmt} s.d. {$selesaiFmt} telah {$request->status}.{$catatanTeks}",
                    'tipe' => 'status_izin',
                    'is_read' => false,
                ]);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => $request->status === 'disetujui'
                ? "Pengajuan {$leave->jenis} berhasil disetujui dan tercatat di Rekap Presensi tanggal " . Carbon::parse($leave->tanggal_mulai)->format('d-m-Y') . " s.d. " . Carbon::parse($leave->tanggal_selesai)->format('d-m-Y') . "."
                : "Pengajuan {$leave->jenis} berhasil ditolak.",
            'data' => $leave->fresh()->load(['employee.user', 'approver.employee'])
        ], 200);
    }
}