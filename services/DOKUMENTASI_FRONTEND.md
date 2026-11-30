# Dokumentasi Implementasi Frontend — SIPRAKA
**Sistem Informasi Presensi & Absensi Karyawan**

## 1. Ringkasan Arsitektur
Frontend **SIPRAKA** dibangun menggunakan **React.js** dan **Tailwind CSS** dengan pendekatan *component-based architecture* yang memisahkan antarmuka pengguna berdasarkan hak akses (*Role-Based UI*):
- **Antarmuka Karyawan (Mobile-First):** Menggunakan navigasi bawah (*Bottom Navigation Bar*) untuk akses cepat presensi berbasis lokasi (GPS) dan biometrik wajah (foto selfie).
- **Antarmuka Administrator (Desktop Dashboard):** Menggunakan navigasi samping (*Sidebar*) untuk pemantauan kehadiran *real-time*, persetujuan izin/cuti, manajemen karyawan, dan konfigurasi radius kantor.

## 2. Struktur Direktori Kode
```text
src/
├── components/
│   ├── NetworkStatusHandler.jsx   # Deteksi status koneksi internet (Online/Offline)
│   └── SelfieAttendanceModal.jsx  # Modul kamera WebRTC, validasi GPS & radius Haversine
├── pages/
│   ├── AuthPage.jsx               # Halaman login multi-role (Karyawan & Admin)
│   ├── EmployeeApp.jsx            # Seluruh modul halaman Karyawan (Beranda, Riwayat, Izin, Profil)
│   └── AdminDashboard.jsx         # Seluruh modul halaman Admin (Dashboard, Manajemen, Pengaturan)
├── services/
│   └── api.js                     # Konfigurasi REST API, JWT Interceptor, & FormData upload
└── App.jsx                        # Root routing dan state autentikasi pengguna