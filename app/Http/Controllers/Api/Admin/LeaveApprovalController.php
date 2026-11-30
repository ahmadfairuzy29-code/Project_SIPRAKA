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
    /**
     * GET /api/admin/leaves
     * Mengambil daftar seluruh permohonan izin/sakit/cuti karyawan (Akses: Admin & Manager).
     */
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['employee.user', 'approver.employee']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $leaves = $query->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'ditolak')")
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

    /**
     * PUT /api/admin/leaves/{id}/status
     * Menyetujui/menolak izin, mencatat approved_by, sinkron ke tabel attendances,
     * dan mengirim notifikasi hasil ke karyawan (Akses: Admin & Manager).
     */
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

        $leave = LeaveRequest::with('employee')->find($id);

        if (!$leave) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pengajuan izin tidak ditemukan.',
                'data' => null
            ], 422);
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
                'approved_by' => auth()->id(),
                'catatan_admin' => $request->catatan_admin,
            ]);

            // Jika disetujui, otomatis buat/perbarui baris kehadiran di tabel attendances
            // sepanjang tanggal_mulai s.d. tanggal_selesai agar karyawan tidak tercatat Alfa
            if ($request->status === 'disetujui') {
                $period = CarbonPeriod::create(
                    Carbon::parse($leave->tanggal_mulai),
                    Carbon::parse($leave->tanggal_selesai)
                );

                foreach ($period as $date) {
                    Attendance::updateOrCreate(
                        [
                            'employee_id' => $leave->employee_id,
                            'tanggal' => $date->toDateString(),
                        ],
                        [
                            'status' => $leave->jenis, // 'izin', 'sakit', atau 'cuti'
                        ]
                    );
                }
            }

            // Kirim notifikasi hasil keputusan ke akun karyawan terkait
            if ($leave->employee && $leave->employee->user_id) {
                $jenisLabel = ucfirst($leave->jenis);
                $statusLabel = $request->status === 'disetujui' ? 'DISETUJUI' : 'DITOLAK';
                $catatanTeks = $request->catatan_admin ? " Catatan: {$request->catatan_admin}" : '';

                Notification::create([
                    'user_id' => $leave->employee->user_id,
                    'judul' => "Pengajuan {$jenisLabel} {$statusLabel}",
                    'pesan' => "Permohonan {$leave->jenis} Anda untuk tanggal {$leave->tanggal_mulai} s.d. {$leave->tanggal_selesai} telah {$request->status}.{$catatanTeks}",
                    'tipe' => 'status_izin',
                    'is_read' => false,
                ]);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => "Pengajuan {$leave->jenis} berhasil {$request->status}.",
            'data' => $leave->fresh()->load(['employee', 'approver.employee'])
        ], 200);
    }
}