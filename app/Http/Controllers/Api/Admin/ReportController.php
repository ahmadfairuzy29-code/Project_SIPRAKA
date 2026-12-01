<?php

namespace App\Http\Controllers\Api\Admin;

use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function buildReportQuery(Request $request)
    {
        $query = Attendance::with(['employee.user']);

        if ($request->filled('divisi')) {
            $divisi = $request->query('divisi');
            $query->whereHas('employee', fn ($q) => $q->where('divisi', $divisi));
        }

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $start = Carbon::parse($request->query('tanggal_mulai'))->toDateString();
            $end = Carbon::parse($request->query('tanggal_selesai'))->toDateString();
            $query->whereDate('tanggal', '>=', $start)->whereDate('tanggal', '<=', $end);
            $label = 'Rentang (' . Carbon::parse($start)->format('d-m-Y') . ' s.d. ' . Carbon::parse($end)->format('d-m-Y') . ')';
        } else {
            $periode = $request->query('periode', 'bulanan');
            if ($periode === 'harian') {
                $tanggal = $request->query('tanggal', Carbon::today()->toDateString());
                $query->whereDate('tanggal', $tanggal);
                $label = 'Harian (' . Carbon::parse($tanggal)->format('d-m-Y') . ')';
            } elseif ($periode === 'mingguan') {
                $tanggalRef = Carbon::parse($request->query('tanggal', Carbon::today()->toDateString()));
                $startWeek = $tanggalRef->copy()->startOfWeek()->toDateString();
                $endWeek = $tanggalRef->copy()->endOfWeek()->toDateString();
                $query->whereBetween('tanggal', [$startWeek, $endWeek]);
                $label = "Mingguan ({$startWeek} s.d. {$endWeek})";
            } else {
                $bulan = $request->query('bulan', Carbon::now()->month);
                $tahun = $request->query('tahun', Carbon::now()->year);
                $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
                $label = "Bulanan (Bulan {$bulan} Tahun {$tahun})";
            }
        }

        $records = $query->orderBy('tanggal', 'desc')->get();

        return [$records, $label];
    }

    public function index(Request $request)
    {
        [$records, $label] = $this->buildReportQuery($request);

        $ringkasan = [
            'hadir' => $records->where('status', 'hadir')->count(),
            'terlambat' => $records->where('status', 'terlambat')->count(),
            'izin' => $records->where('status', 'izin')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
            'cuti' => $records->where('status', 'cuti')->count(),
            'alfa' => $records->where('status', 'alfa')->count(),
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Data rekapitulasi presensi berhasil dimuat.',
            'data' => [
                'periode_label' => $label,
                'ringkasan' => $ringkasan,
                'records' => $records,
            ]
        ], 200);
    }

    public function exportPdf(Request $request)
    {
        [$records, $label] = $this->buildReportQuery($request);

        $pdf = Pdf::loadView('exports.attendance_pdf', [
            'records' => $records,
            'periodeLabel' => $label,
            'tanggalCetak' => Carbon::now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-presensi-sipraka.pdf');
    }

    public function exportExcel(Request $request)
    {
        [$records, $label] = $this->buildReportQuery($request);

        return Excel::download(
            new AttendanceReportExport($records),
            'laporan-presensi-sipraka.xlsx'
        );
    }
}