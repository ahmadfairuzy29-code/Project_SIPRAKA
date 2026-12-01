<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'nip'          => 'required|string|max:50|unique:employees,nip',
            'email'        => 'required|email|max:255|unique:users,email',
            'jabatan'      => 'nullable|string|max:100',
            'divisi'       => 'nullable|string|max:100',
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string',
            'password'     => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'data'    => $validator->errors(),
            ], 422);
        }

        try {
            $result = DB::transaction(function () use ($request) {
                $user = User::create([
                    'email'     => trim($request->email),
                    'password'  => Hash::make($request->password),
                    'role'      => 'karyawan',
                    'is_active' => true,
                ]);

                $employee = Employee::create([
                    'user_id'      => $user->id,
                    'nip'          => trim($request->nip),
                    'nama_lengkap' => trim($request->nama_lengkap),
                    'jabatan'      => $request->filled('jabatan') ? trim($request->jabatan) : 'Staf',
                    'divisi'       => $request->filled('divisi') ? trim($request->divisi) : 'Umum',
                    'no_hp'        => $request->no_hp,
                    'alamat'       => $request->alamat,
                ]);

                return [
                    'user'     => $user,
                    'employee' => $employee,
                ];
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Registrasi akun karyawan berhasil. Silakan login.',
                'data'    => $result,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat mendaftarkan akun: ' . $e->getMessage(),
                'data'    => null,
            ], 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        $identifier = trim((string) (
            $request->input('login')
            ?? $request->input('email')
            ?? $request->input('nip')
            ?? ''
        ));

        $validator = Validator::make([
            'login'    => $identifier,
            'password' => $request->input('password'),
        ], [
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'NIP atau Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'data'    => null,
            ], 422);
        }

        $user = User::with('employee')
            ->where('email', $identifier)
            ->orWhereHas('employee', fn ($q) => $q->where('nip', $identifier))
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'NIP/Email atau kata sandi yang Anda masukkan salah.',
                'data'    => null,
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akun Anda telah dinonaktifkan. Hubungi Administrator.',
                'data'    => null,
            ], 403);
        }

        $token = $user->createToken('sipraka_auth_token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil.',
            'data'    => [
                'token' => $token,
                'role'  => $user->role,
                'user'  => [
                    'id'           => $user->id,
                    'email'        => $user->email,
                    'role'         => $user->role,
                    'is_active'    => $user->is_active,
                    'nama_lengkap' => $user->employee->nama_lengkap ?? $user->email,
                    'nip'          => $user->employee->nip ?? null,
                    'jabatan'      => $user->employee->jabatan ?? null,
                    'divisi'       => $user->employee->divisi ?? null,
                    'foto_profil'  => $user->employee && $user->employee->foto_profil
                        ? asset('storage/' . $user->employee->foto_profil)
                        : null,
                ],
            ],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil. Sesi telah diakhiri.',
            'data'    => null,
        ], 200);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di dalam sistem.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'data'    => null,
            ], 422);
        }

        $token = strtoupper(Str::random(6));

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token'      => $token,
                'created_at' => now(),
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Kode verifikasi reset kata sandi telah dibuat.',
            'data'    => [
                'email'       => $request->email,
                'reset_token' => $token,
            ],
        ], 200);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email',
            'token'    => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'data'    => null,
            ], 422);
        }

        $normalizedToken = strtoupper(trim($request->token));

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $normalizedToken)
            ->first();

        if (!$record || Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode token verifikasi tidak valid atau sudah kedaluwarsa.',
                'data'    => null,
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kata sandi berhasil direset. Silakan login dengan kata sandi baru.',
            'data'    => null,
        ], 200);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'data'    => null,
            ], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kata sandi lama yang Anda masukkan tidak sesuai.',
                'data'    => null,
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kata sandi berhasil diperbarui.',
            'data'    => null,
        ], 200);
    }
}