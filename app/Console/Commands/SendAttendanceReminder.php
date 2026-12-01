<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Notification;
use App\Models\OfficeSetting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendAttendanceReminder extends Command
{
    protected $signature = 'sipraka:send-reminder {--type=masuk : Tipe pengingat (masuk atau pulang)}';
    protected $description = 'Mengirim notifikasi pengingat absen masuk atau pulang ke karyawan dan manager aktif';

    public function handle(): int
    {
        $type = $this->option('type');
        $today = Carbon::today()->toDateString();
        $setting = OfficeSetting::first();

        $activeEmployees = Employee::whereHas('user', function ($q) {
            $q->whereIn('role', ['karyawan', 'manager'])->where('is_active', true);
        })->get();

        $sentCount = 0;

        foreach ($activeEmployees as $employee) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('tanggal', $today)
                ->first();

            if ($type === 'masuk' && !$attendance) {
                $jamMasuk = $setting ? Carbon::parse($setting->jam_masuk)->format('H:i') : '08:00';
                Notification::create([
                    'user_id' => $employee->user_id,
                    'judul' => 'Pengingat Absen Masuk',
                    'pesan' => "Halo {$employee->nama_lengkap}, jangan lupa melakukan absen masuk sebelum pukul {$jamMasuk}.",
                    'tipe' => 'pengingat_absen',
                    'is_read' => false,
                ]);
                $sentCount++;
            }

            if ($type === 'pulang' && $attendance && $attendance->jam_masuk !== null && $attendance->jam_pulang === null) {
                Notification::create([
                    'user_id' => $employee->user_id,
                    'judul' => 'Pengingat Absen Pulang',
                    'pesan' => "Halo {$employee->nama_lengkap}, jam kerja telah selesai. Silakan melakukan absen pulang.",
                    'tipe' => 'pengingat_absen',
                    'is_read' => false,
                ]);
                $sentCount++;
            }
        }

        $this->info("Pengingat absen ({$type}) berhasil dikirim ke {$sentCount} pengguna.");
        return self::SUCCESS;
    }
}