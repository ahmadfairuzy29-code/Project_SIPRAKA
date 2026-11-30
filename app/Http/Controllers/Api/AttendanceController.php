<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OfficeSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    /**
     * Menghitung jarak lurus (dalam meter) antara 2 titik koordinat GPS
     * menggunakan rumus Haversine.
     */
    private function calculateHaversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * GET /api/attendance/today
     * Mengecek status presensi karyawan hari ini untuk Beranda.
     */
    public function today(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee ?? Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $today = Carbon::today()->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('tanggal', $today)
            ->first();

        $officeSetting = OfficeSetting::first();

        if ($attendance) {
            $attendance->foto_masuk_url = $attendance->foto_masuk ? asset('storage/' . $attendance->foto_masuk) : null;
            $attendance->foto_pulang_url = $attendance->foto_pulang ? asset('storage/' . $attendance->foto_pulang) : null;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data status presensi hari ini berhasil dimuat.',
            'data' => [
                'tanggal' => $today,
                'attendance' => $attendance,
                'office_setting' => $officeSetting
            ]
        ], 200);
    }

    /**
     * POST /api/attendance/check-in
     * Validasi radius GPS (Haversine), jam masuk/terlambat, & simpan selfie masuk.
     */
    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat_masuk' => 'required|numeric|between:-90,90',
            'long_masuk' => 'required|numeric|between:-180,180',
            'foto_masuk' => 'required|image|mimes:jpeg,jpg,png|max:5120',
        ], [
            'lat_masuk.required' => 'Koordinat latitude GPS wajib disertakan.',
            'long_masuk.required' => 'Koordinat longitude GPS wajib disertakan.',
            'foto_masuk.required' => 'Foto selfie masuk wajib diambil.',
            'foto_masuk.image' => 'File swafoto harus berupa gambar (JPEG/PNG).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $user = $request->user();
        $employee = $user->employee ?? Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $now = Carbon::now();
        $today = $now->toDateString();

        // Cek duplikasi absen masuk pada hari yang sama
        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing && $existing->jam_masuk !== null) {
            $jamTercatat = Carbon::parse($existing->jam_masuk)->format('H:i');
            return response()->json([
                'status' => 'error',
                'message' => "Anda sudah melakukan absen masuk hari ini pada pukul {$jamTercatat}.",
                'data' => null
            ], 422);
        }

        if ($existing && in_array($existing->status, ['izin', 'sakit', 'cuti'])) {
            return response()->json([
                'status' => 'error',
                'message' => "Anda tercatat sedang {$existing->status} pada hari ini.",
                'data' => null
            ], 422);
        }

        $setting = OfficeSetting::first();
        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengaturan lokasi kantor belum dikonfigurasi oleh Administrator.',
                'data' => null
            ], 422);
        }

        // Validasi Radius Kantor dengan Rumus Haversine
        $distance = $this->calculateHaversine(
            (float) $request->lat_masuk,
            (float) $request->long_masuk,
            (float) $setting->latitude,
            (float) $setting->longitude
        );
        $distanceRounded = (int) round($distance);

        if ($distanceRounded > $setting->radius_meter) {
            return response()->json([
                'status' => 'error',
                'message' => "Absensi ditolak. Jarak Anda saat ini {$distanceRounded} meter dari titik kantor (Maksimal radius: {$setting->radius_meter} meter).",
                'data' => null
            ], 422);
        }

        // Validasi Jam Kerja & Keterlambatan
        $batasTerlambat = Carbon::today()->setTimeFromTimeString($setting->batas_terlambat);
        $statusKehadiran = $now->lte($batasTerlambat) ? 'hadir' : 'terlambat';

        // Simpan foto selfie ke storage/app/public/attendances
        $fotoPath = $request->file('foto_masuk')->store('attendances', 'public');

        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'tanggal' => $today,
            ],
            [
                'jam_masuk' => $now->format('H:i:s'),
                'lat_masuk' => $request->lat_masuk,
                'long_masuk' => $request->long_masuk,
                'foto_masuk' => $fotoPath,
                'status' => $statusKehadiran,
            ]
        );

        $attendance->foto_masuk_url = asset('storage/' . $fotoPath);

        return response()->json([
            'status' => 'success',
            'message' => $statusKehadiran === 'hadir'
                ? 'Absen masuk berhasil dicatat. Selamat bekerja!'
                : 'Absen masuk berhasil dicatat dengan status Terlambat.',
            'data' => [
                'attendance' => $attendance,
                'jarak_meter' => $distanceRounded,
            ]
        ], 200);
    }

    /**
     * POST /api/attendance/check-out
     * Validasi sudah absen masuk, jam pulang, radius GPS, & simpan selfie pulang.
     */
    public function checkOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat_pulang' => 'required|numeric|between:-90,90',
            'long_pulang' => 'required|numeric|between:-180,180',
            'foto_pulang' => 'required|image|mimes:jpeg,jpg,png|max:5120',
        ], [
            'lat_pulang.required' => 'Koordinat latitude GPS wajib disertakan.',
            'long_pulang.required' => 'Koordinat longitude GPS wajib disertakan.',
            'foto_pulang.required' => 'Foto selfie pulang wajib diambil.',
            'foto_pulang.image' => 'File swafoto harus berupa gambar (JPEG/PNG).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $user = $request->user();
        $employee = $user->employee ?? Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $now = Carbon::now();
        $today = $now->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$attendance || $attendance->jam_masuk === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda belum melakukan absen masuk hari ini.',
                'data' => null
            ], 422);
        }

        if ($attendance->jam_pulang !== null) {
            $jamPulangTercatat = Carbon::parse($attendance->jam_pulang)->format('H:i');
            return response()->json([
                'status' => 'error',
                'message' => "Anda sudah melakukan absen pulang hari ini pada pukul {$jamPulangTercatat}.",
                'data' => null
            ], 422);
        }

        $setting = OfficeSetting::first();
        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengaturan lokasi kantor belum dikonfigurasi oleh Administrator.',
                'data' => null
            ], 422);
        }

        // Validasi Jam Pulang Kantor
        $jamPulangKantor = Carbon::today()->setTimeFromTimeString($setting->jam_pulang);
        if ($now->lt($jamPulangKantor)) {
            $formatPulang = $jamPulangKantor->format('H:i');
            return response()->json([
                'status' => 'error',
                'message' => "Belum waktunya absen pulang. Jam pulang kerja adalah pukul {$formatPulang}.",
                'data' => null
            ], 422);
        }

        // Validasi Radius Kantor dengan Rumus Haversine
        $distance = $this->calculateHaversine(
            (float) $request->lat_pulang,
            (float) $request->long_pulang,
            (float) $setting->latitude,
            (float) $setting->longitude
        );
        $distanceRounded = (int) round($distance);

        if ($distanceRounded > $setting->radius_meter) {
            return response()->json([
                'status' => 'error',
                'message' => "Absensi ditolak. Jarak Anda saat ini {$distanceRounded} meter dari titik kantor (Maksimal radius: {$setting->radius_meter} meter).",
                'data' => null
            ], 422);
        }

        // Simpan foto selfie pulang ke storage/app/public/attendances
        $fotoPath = $request->file('foto_pulang')->store('attendances', 'public');

        $attendance->update([
            'jam_pulang' => $now->format('H:i:s'),
            'lat_pulang' => $request->lat_pulang,
            'long_pulang' => $request->long_pulang,
            'foto_pulang' => $fotoPath,
        ]);

        $attendance->foto_masuk_url = $attendance->foto_masuk ? asset('storage/' . $attendance->foto_masuk) : null;
        $attendance->foto_pulang_url = asset('storage/' . $fotoPath);

        return response()->json([
            'status' => 'success',
            'message' => 'Absen pulang berhasil dicatat. Terima kasih atas kerja keras Anda hari ini!',
            'data' => [
                'attendance' => $attendance,
                'jarak_meter' => $distanceRounded,
            ]
        ], 200);
    }

    /**
     * GET /api/attendance/history
     * Mengambil riwayat presensi pribadi dengan filter bulan & tahun.
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee ?? Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $bulan = $request->query('bulan', Carbon::now()->month);
        $tahun = $request->query('tahun', Carbon::now()->year);

        $histories = Attendance::where('employee_id', $employee->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {
                $item->foto_masuk_url = $item->foto_masuk ? asset('storage/' . $item->foto_masuk) : null;
                $item->foto_pulang_url = $item->foto_pulang ? asset('storage/' . $item->foto_pulang) : null;
                return $item;
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat presensi berhasil diambil.',
            'data' => $histories
        ], 200);
    }

    /**
     * GET /api/attendance/history/{id}
     * Mengambil detail satu catatan presensi lengkap dengan koordinat & URL foto.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $employee = $user->employee ?? Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil karyawan tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $attendance = Attendance::where('employee_id', $employee->id)->find($id);

        if (!$attendance) {
            return response()->json([
                'status' => 'error',
                'message' => 'Detail presensi tidak ditemukan.',
                'data' => null
            ], 422);
        }

        $attendance->foto_masuk_url = $attendance->foto_masuk ? asset('storage/' . $attendance->foto_masuk) : null;
        $attendance->foto_pulang_url = $attendance->foto_pulang ? asset('storage/' . $attendance->foto_pulang) : null;

        return response()->json([
            'status' => 'success',
            'message' => 'Detail presensi berhasil diambil.',
            'data' => $attendance
        ], 200);
    }
}