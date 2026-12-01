<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi Karyawan - SIPRAKA</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2563EB; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #2563EB; }
        .meta { margin-bottom: 12px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background-color: #2563EB; color: #ffffff; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .badge { font-weight: bold; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN REKAPITULASI PRESENSI KARYAWAN (SIPRAKA)</h2>
        <div>Periode: {{ $periodeLabel }}</div>
    </div>
    <div class="meta">Dicetak pada: {{ $tanggalCetak }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIP</th>
                <th>Nama Lengkap</th>
                <th>Divisi</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $row->employee->nip ?? '-' }}</td>
                    <td>{{ $row->employee->nama_lengkap ?? '-' }}</td>
                    <td>{{ $row->employee->divisi ?? '-' }}</td>
                    <td>{{ $row->jam_masuk ?? '-' }}</td>
                    <td>{{ $row->jam_pulang ?? '-' }}</td>
                    <td class="badge">{{ $row->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data presensi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>