<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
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
            $cMasuk = Carbon::today()->setTimeFromTimeString($request->jam_masuk);
            $cBatas = Carbon::today()->setTimeFromTimeString($request->batas_terlambat);
            $cPulang = Carbon::today()->setTimeFromTimeString($request->jam_pulang);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format jam tidak valid. Gunakan format HH:MM atau HH:MM:SS.',
                'data' => null
            ], 422);
        }

        if ($cBatas->lt($cMasuk)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Batas terlambat tidak boleh lebih awal dari jam masuk.',
                'data' => null
            ], 422);
        }

        if ($cPulang->lte($cBatas)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jam pulang harus lebih akhir daripada batas terlambat.',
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
            'jam_masuk' => $cMasuk->format('H:i:s'),
            'batas_terlambat' => $cBatas->format('H:i:s'),
            'jam_pulang' => $cPulang->format('H:i:s'),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan jam kerja kantor berhasil diperbarui.',
            'data' => $setting->fresh()
        ], 200);
    }
}