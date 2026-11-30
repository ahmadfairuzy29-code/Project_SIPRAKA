import React, { useState } from 'react';
import {
  LayoutDashboard,
  Users,
  FileCheck,
  ClipboardList,
  Download,
  MapPin,
  Clock,
  User,
  LogOut,
  Check,
  X,
} from 'lucide-react';

export default function AdminDashboard({ onLogout }) {
  const [activeMenu, setActiveMenu] = useState('dashboard');

  const mainMenus = [
    { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { id: 'karyawan', label: 'Data Karyawan', icon: Users },
    { id: 'izin', label: 'Persetujuan Izin/Cuti', icon: FileCheck },
    { id: 'rekap', label: 'Rekap Presensi', icon: ClipboardList },
    { id: 'laporan', label: 'Laporan & Export', icon: Download },
  ];

  const settingMenus = [
    { id: 'lokasi', label: 'Lokasi Kantor & Radius', icon: MapPin },
    { id: 'jam_kerja', label: 'Jam Kerja', icon: Clock },
    { id: 'profil', label: 'Profil', icon: User },
  ];

  return (
    <div className="min-h-screen bg-slate-50 flex">
      {/* SIDEBAR KIRI (Sesuai Desain Figma SIPRAKA) */}
      <aside className="w-64 bg-white border-r border-slate-200 flex flex-col justify-between p-4 shrink-0">
        <div>
          <div className="px-3 py-2 mb-4">
            <h1 className="text-lg font-extrabold text-blue-600 tracking-wide">SIPRAKA</h1>
          </div>

          <nav className="space-y-1">
            {mainMenus.map((item) => {
              const Icon = item.icon;
              const active = activeMenu === item.id;
              return (
                <button
                  key={item.id}
                  onClick={() => setActiveMenu(item.id)}
                  className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition ${
                    active
                      ? 'bg-blue-50 text-blue-600 font-semibold'
                      : 'text-slate-600 hover:bg-slate-50'
                  }`}
                >
                  <Icon size={16} />
                  {item.label}
                </button>
              );
            })}
          </nav>

          <div className="mt-6 pt-4 border-t border-slate-100">
            <p className="px-3 text-[10px] font-bold text-slate-400 tracking-wider uppercase mb-2">
              PENGATURAN
            </p>
            <nav className="space-y-1">
              {settingMenus.map((item) => {
                const Icon = item.icon;
                const active = activeMenu === item.id;
                return (
                  <button
                    key={item.id}
                    onClick={() => setActiveMenu(item.id)}
                    className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition ${
                      active
                        ? 'bg-blue-50 text-blue-600 font-semibold'
                        : 'text-slate-600 hover:bg-slate-50'
                    }`}
                  >
                    <Icon size={16} />
                    {item.label}
                  </button>
                );
              })}

              <button
                onClick={onLogout}
                className="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition"
              >
                <LogOut size={16} />
                Keluar
              </button>
            </nav>
          </div>
        </div>
      </aside>

      {/* AREA KONTEN UTAMA KANAN */}
      <main className="flex-1 p-8 overflow-y-auto">
        {/* 1. DASHBOARD */}
        {activeMenu === 'dashboard' && (
          <div>
            <h2 className="text-xl font-bold text-slate-800">Dashboard</h2>
            <p className="text-xs text-slate-500 mt-0.5 mb-6">Ringkasan kehadiran hari ini</p>

            {/* 4 Kartu Statistik Sesuai Angka di Cuplikan Figma */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
              <div className="bg-white p-5 rounded-xl border border-slate-200/70 shadow-2xs">
                <p className="text-2xl font-bold text-emerald-600">128</p>
                <p className="text-xs text-slate-500 mt-1">Hadir</p>
              </div>
              <div className="bg-white p-5 rounded-xl border border-slate-200/70 shadow-2xs">
                <p className="text-2xl font-bold text-amber-500">9</p>
                <p className="text-xs text-slate-500 mt-1">Terlambat</p>
              </div>
              <div className="bg-white p-5 rounded-xl border border-slate-200/70 shadow-2xs">
                <p className="text-2xl font-bold text-blue-600">6</p>
                <p className="text-xs text-slate-500 mt-1">Izin, Sakit, Cuti</p>
              </div>
              <div className="bg-white p-5 rounded-xl border border-slate-200/70 shadow-2xs">
                <p className="text-2xl font-bold text-red-600">3</p>
                <p className="text-xs text-slate-500 mt-1">Alfa</p>
              </div>
            </div>

            <div className="bg-white rounded-xl border border-slate-200/70 p-5">
              <h3 className="text-sm font-bold text-slate-800 mb-3">Log Presensi Terbaru</h3>
              <table className="w-full text-left text-xs">
                <thead>
                  <tr className="border-b border-slate-100 text-slate-400">
                    <th className="pb-2.5">Nama Karyawan</th>
                    <th className="pb-2.5">Jam Masuk</th>
                    <th className="pb-2.5">Status</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  <tr>
                    <td className="py-3 font-medium text-slate-800">Fatimah Azzahra</td>
                    <td className="py-3 text-slate-600">07:52 WIB</td>
                    <td className="py-3"><span className="px-2 py-0.5 rounded bg-emerald-50 text-emerald-600 font-medium">Hadir</span></td>
                  </tr>
                  <tr>
                    <td className="py-3 font-medium text-slate-800">Budi Santoso</td>
                    <td className="py-3 text-slate-600">08:12 WIB</td>
                    <td className="py-3"><span className="px-2 py-0.5 rounded bg-amber-50 text-amber-600 font-medium">Terlambat</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* 2. DATA KARYAWAN */}
        {activeMenu === 'karyawan' && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70">
            <div className="flex justify-between items-center mb-4">
              <h2 className="text-lg font-bold text-slate-800">Data Karyawan</h2>
              <button className="bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-lg">+ Tambah Karyawan</button>
            </div>
            <table className="w-full text-left text-xs">
              <thead className="border-b border-slate-100 text-slate-400">
                <tr>
                  <th className="pb-2.5">NIP</th>
                  <th className="pb-2.5">Nama</th>
                  <th className="pb-2.5">Jabatan</th>
                  <th className="pb-2.5">Status</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                <tr>
                  <td className="py-3">19980412202601</td>
                  <td className="py-3 font-semibold">Fatimah Azzahra</td>
                  <td className="py-3">Staf Administrasi</td>
                  <td className="py-3 text-emerald-600 font-medium">Aktif</td>
                </tr>
              </tbody>
            </table>
          </div>
        )}

        {/* 3. PERSETUJUAN IZIN/CUTI */}
        {activeMenu === 'izin' && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70 space-y-4">
            <h2 className="text-lg font-bold text-slate-800">Persetujuan Izin / Cuti</h2>
            <div className="p-4 border border-slate-100 rounded-xl flex items-center justify-between">
              <div>
                <p className="text-sm font-bold text-slate-800">Ahmad Fauzi — Sakit</p>
                <p className="text-xs text-slate-500">Tanggal: 30 Nov 2026 • Lampiran Surat Dokter tersedia</p>
              </div>
              <div className="flex gap-2">
                <button className="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100"><Check size={16} /></button>
                <button className="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100"><X size={16} /></button>
              </div>
            </div>
          </div>
        )}

        {/* 4. REKAP PRESENSI & 5. LAPORAN & EXPORT */}
        {(activeMenu === 'rekap' || activeMenu === 'laporan') && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70 space-y-4">
            <div className="flex justify-between items-center">
              <h2 className="text-lg font-bold text-slate-800">
                {activeMenu === 'rekap' ? 'Rekap Presensi Bulanan' : 'Laporan & Export Data'}
              </h2>
              <button className="bg-emerald-600 text-white text-xs font-semibold px-4 py-2 rounded-lg flex items-center gap-2">
                <Download size={14} /> Export Excel / PDF
              </button>
            </div>
            <p className="text-xs text-slate-500">Periode: November 2026 (Total 146 Karyawan)</p>
          </div>
        )}

        {/* 6. PENGATURAN: LOKASI KANTOR & RADIUS */}
        {activeMenu === 'lokasi' && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70 max-w-lg space-y-4">
            <h2 className="text-lg font-bold text-slate-800">Lokasi Kantor & Radius GPS</h2>
            <div>
              <label className="block text-xs font-semibold text-slate-700 mb-1">Koordinat Kantor (Latitude, Longitude)</label>
              <input type="text" defaultValue="-6.200000, 106.816666" className="w-full p-2.5 text-sm border border-slate-200 rounded-lg" />
            </div>
            <div>
              <label className="block text-xs font-semibold text-slate-700 mb-1">Batas Radius Maksimal (Meter)</label>
              <input type="number" defaultValue={50} className="w-full p-2.5 text-sm border border-slate-200 rounded-lg" />
            </div>
            <button className="bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg">Simpan Pengaturan Lokasi</button>
          </div>
        )}

        {/* 7. PENGATURAN: JAM KERJA */}
        {activeMenu === 'jam_kerja' && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70 max-w-lg space-y-4">
            <h2 className="text-lg font-bold text-slate-800">Pengaturan Jam Kerja</h2>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-xs font-semibold text-slate-700 mb-1">Jam Masuk</label>
                <input type="time" defaultValue="08:00" className="w-full p-2.5 text-sm border border-slate-200 rounded-lg" />
              </div>
              <div>
                <label className="block text-xs font-semibold text-slate-700 mb-1">Jam Pulang</label>
                <input type="time" defaultValue="17:00" className="w-full p-2.5 text-sm border border-slate-200 rounded-lg" />
              </div>
            </div>
            <button className="bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg">Simpan Jam Kerja</button>
          </div>
        )}

        {/* 8. PENGATURAN: PROFIL ADMIN */}
        {activeMenu === 'profil' && (
          <div className="bg-white p-6 rounded-xl border border-slate-200/70 max-w-lg space-y-3">
            <h2 className="text-lg font-bold text-slate-800">Profil Administrator</h2>
            <p className="text-xs text-slate-600">Nama: <b>Admin HRD SIPRAKA</b></p>
            <p className="text-xs text-slate-600">Email: <b>admin@sipraka.id</b></p>
          </div>
        )}
      </main>
    </div>
  );
}