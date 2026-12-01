<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Collection $records;
    protected int $rowNumber = 0;

    public function __construct(Collection $records)
    {
        $this->records = $records;
    }

    public function collection(): Collection
    {
        return $this->records;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'NIP',
            'Nama Lengkap',
            'Divisi',
            'Jabatan',
            'Jam Masuk',
            'Jam Pulang',
            'Status Kehadiran',
        ];
    }

    public function map($attendance): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $attendance->tanggal ? Carbon::parse($attendance->tanggal)->format('d-m-Y') : '-',
            $attendance->employee->nip ?? '-',
            $attendance->employee->nama_lengkap ?? '-',
            $attendance->employee->divisi ?? '-',
            $attendance->employee->jabatan ?? '-',
            $attendance->jam_masuk ?? '-',
            $attendance->jam_pulang ?? '-',
            strtoupper($attendance->status),
        ];
    }
}