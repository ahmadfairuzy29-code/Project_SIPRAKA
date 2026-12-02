<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Notification;
use App\Models\OfficeSetting;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            $this->call(DatabaseSeeder::class);
        }

        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $yesterday = $today->copy()->subDay();
        $startDate = $today->copy()->subDays(60);

        $setting = OfficeSetting::first();
        $baseLat = $setting ? (float) $setting->latitude : 5.18010000;
        $baseLng = $setting ? (float) $setting->longitude : 97.14120000;

        $admin = User::where('role', 'admin')->first();
        $mainManager = User::where('email', 'manager@sipraka.com')->first();
        $budiUser = User::where('email', 'budi@sipraka.com')->first();

        // 1. Tambah 10 akun realistis lintas divisi (termasuk 1 Manager tambahan & 1 akun Nonaktif)
        $extraAccounts = [
            [
                'email' => 'andi.pratama@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2025001', 'nama_lengkap' => 'Andi Pratama', 'jabatan' => 'Staf Operasional',
                'divisi' => 'Operasional', 'no_hp' => '083877071026', 'alamat' => 'Lhokseumawe',
            ],
            [
                'email' => 'siti.rahma@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2025002', 'nama_lengkap' => 'Siti Rahma', 'jabatan' => 'Staf Keuangan',
                'divisi' => 'Keuangan', 'no_hp' => '082174129701', 'alamat' => 'Banda Sakti, Lhokseumawe',
            ],
            [
                'email' => 'fatimah.azahara@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2025004', 'nama_lengkap' => 'Fatimah Azahara', 'jabatan' => 'Staf Keuangan',
                'divisi' => 'Keuangan', 'no_hp' => '082174129704', 'alamat' => 'Muara Dua, Lhokseumawe',
            ],
            [
                'email' => 'rizky.maulana@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2025005', 'nama_lengkap' => 'Rizky Maulana', 'jabatan' => 'Supervisor Lapangan',
                'divisi' => 'Operasional', 'no_hp' => '082174129705', 'alamat' => 'Blang Mangat, Lhokseumawe',
            ],
            [
                'email' => 'dewi.lestari@sipraka.com', 'role' => 'manager', 'is_active' => true,
                'nip' => '2025006', 'nama_lengkap' => 'Dewi Lestari', 'jabatan' => 'Manajer Keuangan',
                'divisi' => 'Keuangan', 'no_hp' => '082174129706', 'alamat' => 'Muara Satu, Lhokseumawe',
            ],
            [
                'email' => 'hassila.zuhra@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2026002', 'nama_lengkap' => 'Hassila Zuhra', 'jabatan' => 'Staf Administrasi',
                'divisi' => 'SDM & Umum', 'no_hp' => '082174129738', 'alamat' => 'Lhokseumawe',
            ],
            [
                'email' => 'fajar.nugroho@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2026003', 'nama_lengkap' => 'Fajar Nugroho', 'jabatan' => 'Backend Developer',
                'divisi' => 'Teknologi Informasi', 'no_hp' => '085260112233', 'alamat' => 'Krueng Geukueh',
            ],
            [
                'email' => 'nadia.putri@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2026004', 'nama_lengkap' => 'Nadia Putri', 'jabatan' => 'UI/UX Designer',
                'divisi' => 'Teknologi Informasi', 'no_hp' => '085260112244', 'alamat' => 'Cunda, Lhokseumawe',
            ],
            [
                'email' => 'teuku.farhan@sipraka.com', 'role' => 'karyawan', 'is_active' => true,
                'nip' => '2026005', 'nama_lengkap' => 'Teuku Farhan', 'jabatan' => 'Staf HRD',
                'divisi' => 'SDM & Umum', 'no_hp' => '085260112255', 'alamat' => 'Simpang Empat, Lhokseumawe',
            ],
            [
                'email' => 'hendra.gunawan@sipraka.com', 'role' => 'karyawan', 'is_active' => false,
                'nip' => '2024099', 'nama_lengkap' => 'Hendra Gunawan', 'jabatan' => 'Eks Staf Logistik',
                'divisi' => 'Operasional', 'no_hp' => '081360009999', 'alamat' => 'Lhokseumawe',
            ],
        ];

        foreach ($extraAccounts as $acc) {
            $user = User::firstOrCreate(
                ['email' => $acc['email']],
                [
                    'password' => Hash::make('password123'),
                    'role' => $acc['role'],
                    'is_active' => $acc['is_active'],
                ]
            );

            Employee::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $acc['nip'],
                    'nama_lengkap' => $acc['nama_lengkap'],
                    'jabatan' => $acc['jabatan'],
                    'divisi' => $acc['divisi'],
                    'no_hp' => $acc['no_hp'],
                    'alamat' => $acc['alamat'],
                ]
            );
        }

        // Helper mencari hari kerja (Senin-Jumat) mundur N hari kerja dari hari ini
        $pastWorkdays = [];
        foreach (CarbonPeriod::create($startDate, $yesterday) as $d) {
            if (!$d->isWeekend()) {
                $pastWorkdays[] = $d->copy();
            }
        }
        $totalWorkdays = count($pastWorkdays);

        // Helper mencari hari kerja mendatang
        $futureWorkdays = [];
        $cursor = $today->copy()->addDay();
        while (count($futureWorkdays) < 10) {
            if (!$cursor->isWeekend()) {
                $futureWorkdays[] = $cursor->copy();
            }
            $cursor->addDay();
        }

        $empByNip = Employee::with('user')->get()->keyBy('nip');

        // 2. Buat Pengajuan Izin/Sakit/Cuti Historis (Disetujui & Ditolak) + Aktif (Menunggu)
        $leaveTemplates = [
            // --- HISTORIS DISETUJUI (otomatis disinkron ke attendances sebelum hari ini) ---
            [
                'nip' => 'EMP001', 'jenis' => 'sakit', 'start' => $pastWorkdays[max(0, $totalWorkdays - 8)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 7)], 'status' => 'disetujui',
                'alasan' => 'Demam tinggi dan istirahat sesuai anjuran dokter.',
                'approver_id' => $mainManager->id, 'catatan' => 'Semoga lekas sembuh, surat dokter sudah diterima.',
            ],
            [
                'nip' => 'EMP001', 'jenis' => 'cuti', 'start' => $pastWorkdays[max(0, $totalWorkdays - 25)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 23)], 'status' => 'disetujui',
                'alasan' => 'Cuti tahunan keperluan acara keluarga di luar kota.',
                'approver_id' => $mainManager->id, 'catatan' => 'Disetujui, pastikan serah terima tugas selesai.',
            ],
            [
                'nip' => '2025001', 'jenis' => 'izin', 'start' => $pastWorkdays[max(0, $totalWorkdays - 12)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 12)], 'status' => 'disetujui',
                'alasan' => 'Mengurus perpanjangan dokumen kependudukan.',
                'approver_id' => $mainManager->id, 'catatan' => 'Disetujui.',
            ],
            [
                'nip' => '2025002', 'jenis' => 'sakit', 'start' => $pastWorkdays[max(0, $totalWorkdays - 5)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 4)], 'status' => 'disetujui',
                'alasan' => 'Flu berat dan rawat jalan di klinik.',
                'approver_id' => $admin->id, 'catatan' => 'Istirahat yang cukup.',
            ],
            [
                'nip' => '2025004', 'jenis' => 'cuti', 'start' => $pastWorkdays[max(0, $totalWorkdays - 18)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 16)], 'status' => 'disetujui',
                'alasan' => 'Cuti keluarga.',
                'approver_id' => $admin->id, 'catatan' => 'Disetujui oleh HRD.',
            ],
            [
                'nip' => 'MGR001', 'jenis' => 'izin', 'start' => $pastWorkdays[max(0, $totalWorkdays - 15)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 15)], 'status' => 'disetujui',
                'alasan' => 'Keperluan dinas eksternal dan urusan keluarga mendesak.',
                'approver_id' => $admin->id, 'catatan' => 'Disetujui Administrator.',
            ],
            // Disetujui mencakup HARI INI (untuk 2 karyawan non-demo agar kartu Izin/Sakit/Cuti hari ini terisi)
            [
                'nip' => '2026002', 'jenis' => 'sakit', 'start' => $yesterday,
                'end' => $today, 'status' => 'disetujui',
                'alasan' => 'Sakit lambung, butuh istirahat 2 hari.',
                'approver_id' => $mainManager->id, 'catatan' => 'Disetujui, lekas membaik.',
            ],
            [
                'nip' => '2026005', 'jenis' => 'izin', 'start' => $today,
                'end' => $today, 'status' => 'disetujui',
                'alasan' => 'Menghadiri wisuda saudara kandung.',
                'approver_id' => $admin->id, 'catatan' => 'Izin disetujui.',
            ],

            // --- HISTORIS DITOLAK ---
            [
                'nip' => 'EMP001', 'jenis' => 'izin', 'start' => $pastWorkdays[max(0, $totalWorkdays - 4)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 4)], 'status' => 'ditolak',
                'alasan' => 'Urusan pribadi mendadak.',
                'approver_id' => $mainManager->id, 'catatan' => 'Mohon maaf ditolak karena bertepatan dengan jadwal rilis sistem.',
            ],
            [
                'nip' => '2025005', 'jenis' => 'cuti', 'start' => $pastWorkdays[max(0, $totalWorkdays - 9)],
                'end' => $pastWorkdays[max(0, $totalWorkdays - 8)], 'status' => 'ditolak',
                'alasan' => 'Liburan pribadi.',
                'approver_id' => $admin->id, 'catatan' => 'Kuota personel operasional sedang terbatas pada tanggal tersebut.',
            ],

            // --- AKTIF MENUNGGU PERSETUJUAN (untuk review fitur Approve/Reject & Anti Self-Approval Manager) ---
            [
                'nip' => 'EMP001', 'jenis' => 'cuti', 'start' => $futureWorkdays[2],
                'end' => $futureWorkdays[3], 'status' => 'menunggu',
                'alasan' => 'Pengajuan cuti tahunan untuk keperluan keluarga.',
                'approver_id' => null, 'catatan' => null,
            ],
            [
                'nip' => '2025001', 'jenis' => 'sakit', 'start' => $futureWorkdays[0],
                'end' => $futureWorkdays[1], 'status' => 'menunggu',
                'alasan' => 'Kontrol rutin dokter spesialis di rumah sakit.',
                'approver_id' => null, 'catatan' => null,
            ],
            [
                'nip' => '2026003', 'jenis' => 'izin', 'start' => $futureWorkdays[1],
                'end' => $futureWorkdays[1], 'status' => 'menunggu',
                'alasan' => 'Mengurus perpanjangan SIM dan administrasi bank.',
                'approver_id' => null, 'catatan' => null,
            ],
            [
                'nip' => 'MGR001', 'jenis' => 'cuti', 'start' => $futureWorkdays[4],
                'end' => $futureWorkdays[5], 'status' => 'menunggu',
                'alasan' => 'Cuti tahunan Manager (uji proteksi: hanya Administrator yang bisa memproses).',
                'approver_id' => null, 'catatan' => null,
            ],
        ];

        $approvedLeaveMap = [];

        foreach ($leaveTemplates as $tpl) {
            $emp = $empByNip->get($tpl['nip']);
            if (!$emp) {
                continue;
            }

            $createdAt = $tpl['status'] === 'menunggu'
                ? $now->copy()->subHours(rand(2, 18))
                : $tpl['start']->copy()->subDays(2)->setTime(9, rand(10, 50));

            $leave = LeaveRequest::create([
                'employee_id' => $emp->id,
                'jenis' => $tpl['jenis'],
                'tanggal_mulai' => $tpl['start']->toDateString(),
                'tanggal_selesai' => $tpl['end']->toDateString(),
                'alasan' => $tpl['alasan'],
                'status' => $tpl['status'],
                'approved_by' => $tpl['approver_id'],
                'catatan_admin' => $tpl['catatan'],
                'created_at' => $createdAt,
                'updated_at' => $tpl['status'] === 'menunggu' ? $createdAt : $createdAt->copy()->addHours(3),
            ]);

            if ($tpl['status'] === 'disetujui') {
                foreach (CarbonPeriod::create($tpl['start'], $tpl['end']) as $ld) {
                    if ($ld->lte($today) && !$ld->isWeekend()) {
                        $dateKey = $ld->toDateString();
                        $approvedLeaveMap[$emp->id . '|' . $dateKey] = $tpl['jenis'];

                        Attendance::updateOrCreate(
                            [
                                'employee_id' => $emp->id,
                                'tanggal' => $dateKey,
                            ],
                            [
                                'status' => $tpl['jenis'],
                                'created_at' => $ld->copy()->setTime(8, 0),
                                'updated_at' => $ld->copy()->setTime(8, 0),
                            ]
                        );
                    }
                }
            }

            // Buat notifikasi yang selaras dengan status pengajuan
            if ($tpl['status'] === 'disetujui' || $tpl['status'] === 'ditolak') {
                $jenisLabel = ucfirst($tpl['jenis']);
                $statusUpper = strtoupper($tpl['status']);
                Notification::create([
                    'user_id' => $emp->user_id,
                    'judul' => "Pengajuan {$jenisLabel} {$statusUpper}",
                    'pesan' => "Permohonan {$tpl['jenis']} Anda tanggal {$tpl['start']->format('d-m-Y')} s.d. {$tpl['end']->format('d-m-Y')} telah {$tpl['status']}. Catatan: {$tpl['catatan']}",
                    'tipe' => 'status_izin',
                    'is_read' => $tpl['start']->lt($today->copy()->subDays(6)),
                    'created_at' => $createdAt->copy()->addHours(3),
                    'updated_at' => $createdAt->copy()->addHours(3),
                ]);
            } elseif ($tpl['status'] === 'menunggu') {
                $targetApprovers = $emp->user->role === 'manager'
                    ? [$admin]
                    : [$admin, $mainManager];

                foreach ($targetApprovers as $appUser) {
                    if (!$appUser) {
                        continue;
                    }
                    Notification::create([
                        'user_id' => $appUser->id,
                        'judul' => 'Pengajuan ' . ucfirst($tpl['jenis']) . ' Baru',
                        'pesan' => "{$emp->nama_lengkap} ({$emp->nip}) mengajukan {$tpl['jenis']} untuk tanggal {$tpl['start']->format('d-m-Y')} s.d. {$tpl['end']->format('d-m-Y')}.",
                        'tipe' => 'status_izin',
                        'is_read' => false,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }

        // 3. Generate Riwayat Presensi 60 Hari Kerja SEBELUM HARI INI (Hadir, Terlambat, Alfa)
        $activeWorkforce = Employee::with('user')
            ->whereHas('user', fn ($q) => $q->whereIn('role', ['karyawan', 'manager'])->where('is_active', true))
            ->get();

        // Pola deterministik agar setiap karyawan punya variasi realistis (hadir, terlambat, alfa)
        foreach ($activeWorkforce as $empIndex => $emp) {
            foreach ($pastWorkdays as $dayIndex => $date) {
                $dateStr = $date->toDateString();
                if (isset($approvedLeaveMap[$emp->id . '|' . $dateStr])) {
                    continue;
                }

                $seedVal = (($emp->id * 31) + ($dayIndex * 17) + ($empIndex * 7)) % 100;

                if ($seedVal < 8) {
                    // Alfa (~8%)
                    Attendance::updateOrCreate(
                        ['employee_id' => $emp->id, 'tanggal' => $dateStr],
                        [
                            'jam_masuk' => null,
                            'jam_pulang' => null,
                            'lat_masuk' => null,
                            'long_masuk' => null,
                            'lat_pulang' => null,
                            'long_pulang' => null,
                            'status' => 'alfa',
                            'created_at' => $date->copy()->setTime(18, 0),
                            'updated_at' => $date->copy()->setTime(18, 0),
                        ]
                    );
                } elseif ($seedVal < 26) {
                    // Terlambat (~18%) - masuk antara 08:16 s.d. 09:05
                    $lateMinutes = 16 + ($seedVal % 48);
                    $inTime = $date->copy()->setTime(8, 0)->addMinutes($lateMinutes)->addSeconds(($dayIndex * 13) % 60);
                    $outTime = $date->copy()->setTime(17, 5 + ($seedVal % 35))->addSeconds(($empIndex * 19) % 60);

                    $jitterLatIn = ((($seedVal % 7) - 3) * 0.00008);
                    $jitterLngIn = ((($dayIndex % 7) - 3) * 0.00008);

                    Attendance::updateOrCreate(
                        ['employee_id' => $emp->id, 'tanggal' => $dateStr],
                        [
                            'jam_masuk' => $inTime->format('H:i:s'),
                            'jam_pulang' => $outTime->format('H:i:s'),
                            'lat_masuk' => round($baseLat + $jitterLatIn, 8),
                            'long_masuk' => round($baseLng + $jitterLngIn, 8),
                            'lat_pulang' => round($baseLat - ($jitterLatIn / 2), 8),
                            'long_pulang' => round($baseLng + ($jitterLngIn / 2), 8),
                            'status' => 'terlambat',
                            'created_at' => $inTime,
                            'updated_at' => $outTime,
                        ]
                    );
                } else {
                    // Hadir Tepat Waktu (~74%) - masuk antara 07:32 s.d. 08:12
                    $offsetMin = ($seedVal % 40);
                    $inTime = $date->copy()->setTime(7, 32)->addMinutes($offsetMin)->addSeconds(($dayIndex * 11) % 60);
                    $outTime = $date->copy()->setTime(17, 1 + ($seedVal % 28))->addSeconds(($empIndex * 23) % 60);

                    $jitterLatIn = ((($seedVal % 5) - 2) * 0.00007);
                    $jitterLngIn = ((($dayIndex % 5) - 2) * 0.00007);

                    Attendance::updateOrCreate(
                        ['employee_id' => $emp->id, 'tanggal' => $dateStr],
                        [
                            'jam_masuk' => $inTime->format('H:i:s'),
                            'jam_pulang' => $outTime->format('H:i:s'),
                            'lat_masuk' => round($baseLat + $jitterLatIn, 8),
                            'long_masuk' => round($baseLng + $jitterLngIn, 8),
                            'lat_pulang' => round($baseLat + ($jitterLatIn / 2), 8),
                            'long_pulang' => round($baseLng - ($jitterLngIn / 2), 8),
                            'status' => 'hadir',
                            'created_at' => $inTime,
                            'updated_at' => $outTime,
                        ]
                    );
                }
            }
        }

        // 4. Data Presensi HARI INI untuk karyawan non-demo (jam masuk selalu <= waktu sekarang)
        // Akun EMP001 (Budi) & MGR001 (Andi) dibiarkan belum absen hari ini agar bisa dites live
        $safeTime = function (int $hour, int $minute) use ($today, $now): Carbon {
            $t = $today->copy()->setTime($hour, $minute, rand(5, 50));
            return $t->gt($now) ? $now->copy()->subMinutes(rand(3, 15)) : $t;
        };

        $todaySample = [
            ['nip' => '2025001', 'status' => 'hadir', 'h' => 7, 'm' => 48],
            ['nip' => '2025004', 'status' => 'hadir', 'h' => 7, 'm' => 54],
            ['nip' => '2025006', 'status' => 'hadir', 'h' => 7, 'm' => 58], // Dewi Lestari (Manager Keuangan)
            ['nip' => '2026003', 'status' => 'hadir', 'h' => 8, 'm' => 6],
            ['nip' => '2025002', 'status' => 'terlambat', 'h' => 8, 'm' => 23],
            ['nip' => '2025005', 'status' => 'terlambat', 'h' => 8, 'm' => 41],
            ['nip' => '2026004', 'status' => 'alfa', 'h' => null, 'm' => null],
        ];

        foreach ($todaySample as $idx => $row) {
            $emp = $empByNip->get($row['nip']);
            if (!$emp) {
                continue;
            }
            if ($row['status'] === 'alfa') {
                Attendance::updateOrCreate(
                    ['employee_id' => $emp->id, 'tanggal' => $today->toDateString()],
                    [
                        'status' => 'alfa',
                        'created_at' => $safeTime(9, 30),
                        'updated_at' => $safeTime(9, 30),
                    ]
                );
            } else {
                $tIn = $safeTime($row['h'], $row['m']);
                Attendance::updateOrCreate(
                    ['employee_id' => $emp->id, 'tanggal' => $today->toDateString()],
                    [
                        'jam_masuk' => $tIn->format('H:i:s'),
                        'jam_pulang' => null,
                        'lat_masuk' => round($baseLat + (($idx - 2) * 0.00006), 8),
                        'long_masuk' => round($baseLng + (($idx - 2) * 0.00006), 8),
                        'status' => $row['status'],
                        'created_at' => $tIn,
                        'updated_at' => $tIn,
                    ]
                );
            }
        }

        // 5. Tambahkan Notifikasi Pengingat Absen Historis untuk EMP001 & MGR001
        foreach ([$budiUser, $mainManager] as $u) {
            if (!$u) {
                continue;
            }
            Notification::create([
                'user_id' => $u->id,
                'judul' => 'Pengingat Absen Masuk',
                'pesan' => 'Halo, jangan lupa melakukan absen masuk sebelum pukul 08:00.',
                'tipe' => 'pengingat_absen',
                'is_read' => false,
                'created_at' => $safeTime(7, 45),
                'updated_at' => $safeTime(7, 45),
            ]);
            Notification::create([
                'user_id' => $u->id,
                'judul' => 'Pengingat Absen Pulang',
                'pesan' => 'Jam kerja hari kemarin telah selesai. Terima kasih telah melakukan absen pulang tepat waktu.',
                'tipe' => 'pengingat_absen',
                'is_read' => true,
                'created_at' => $yesterday->copy()->setTime(17, 0),
                'updated_at' => $yesterday->copy()->setTime(17, 5),
            ]);
        }
    }
}