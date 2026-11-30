<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    /**
     * GET /api/admin/settings
     * Melihat info titik lokasi kantor, radius, dan jam kerja (Akses: Admin & Manager).
     */
    public function show()
    {
        $setting = OfficeSetting::first();

        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pengaturan kantor belum tersedia.',
                'data' => null
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan kantor berhasil dimuat.',
            'data' => $setting
        ], 200);
    }

    /**
     * PUT /api/admin/settings/location
     * Memperbarui nama_kantor, latitude, longitude, dan radius_meter (Khusus Admin).
     */
    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kantor' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        $setting = OfficeSetting::first();
        if (!$setting) {
            $setting = OfficeSetting::create([
                'nama_kantor' => $request->nama_kantor,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius_meter' => $request->radius_meter,
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '17:00:00',
            ]);
        } else {
            $setting->update([
                'nama_kantor' => $request->nama_kantor,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius_meter' => $request->radius_meter,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Titik koordinat lokasi kantor dan radius berhasil diperbarui.',
            'data' => $setting->fresh()
        ], 200);
    }

    /**
     * PUT /api/admin/settings/hours
     * Memperbarui jam_masuk, batas_terlambat, dan jam_pulang (Khusus Admin).
     */
    public function updateHours(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jam_masuk' => 'required|string',
            'batas_terlambat' => 'required|string',
            'jam_pulang' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'data' => null
            ], 422);
        }

        try {
            $jamMasuk = Carbon::parse($request->jam_masuk)->format('H:i:s');
            $batasTerlambat = Carbon::parse($request->batas_terlambat)->format('H:i:s');
            $jamPulang = Carbon::parse($request->jam_pulang)->format('H:i:s');
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format jam tidak valid. Gunakan format HH:MM atau HH:MM:SS.',
                'data' => null
            ], 422);
        }

        $setting = OfficeSetting::first();
        if (!$setting) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pengaturan kantor belum tersedia.',
                'data' => null
            ], 422);
        }

        $setting->update([
            'jam_masuk' => $jamMasuk,
            'batas_terlambat' => $batasTerlambat,
            'jam_pulang' => $jamPulang,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan jam kerja kantor berhasil diperbarui.',
            'data' => $setting->fresh()
        ], 200);
    }
}