import React, { useState } from 'react';
import { Home, Clock, FileText, User, Camera, LogOut, Edit3, CheckCircle2 } from 'lucide-react';
import SelfieAttendanceModal from './SelfieAttendanceModal';

export default function EmployeeApp({ user, onLogout }) {
  const [activeTab, setActiveTab] = useState('beranda'); // 'beranda' | 'riwayat' | 'izin' | 'profil'
  const [showCameraModal, setShowCameraModal] = useState(null); // 'Masuk' | 'Pulang' | null
  const [logs, setLogs] = useState([
    { id: 1, date: '29 Nov 2026', in: '07:52', out: '-', status: 'Hadir' },
    { id: 2, date: '28 Nov 2026', in: '08:04', out: '17:05', status: 'Terlambat' },
    { id: 3, date: '27 Nov 2026', in: '07:45', out: '17:00', status: 'Hadir' },
  ]);

  const handleAttendanceSuccess = (data) => {
    setLogs((prev) => [
      { id: Date.now(), date: 'Hari Ini', in: data.timestamp, out: '-', status: 'Hadir' },
      ...prev,
    ]);
    setShowCameraModal(null);
  };

  return (
    <div className="min-h-screen bg-slate-50 flex justify-center">
      {/* Container Mobile */}
      <div className="w-full max-w-md bg-white min-h-screen flex flex-col justify-between shadow-xs relative pb-20">
        
        {/* KONTEN HALAMAN */}
        <div className="p-5">
          {/* 1. HALAMAN BERANDA */}
          {activeTab === 'beranda' && (
            <div className="space-y-5">
              <div className="bg-blue-600 text-white p-5 rounded-2xl">
                <p className="text-xs text-blue-100">Selamat Bekerja,</p>
                <h2 className="text-lg font-bold">{user?.name || 'Fatimah Azzahra'}</h2>
                <p className="text-xs text-blue-100 mt-0.5">Divisi Operasional • Shift Pagi (08:00 - 17:00)</p>

                <div className="grid grid-cols-2 gap-3 mt-5">
                  <button
                    onClick={() => setShowCameraModal('Masuk')}
                    className="bg-white text-blue-600 py-2.5 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 shadow-xs"
                  >
                    <Camera size={16} /> Absen Masuk
                  </button>
                  <button
                    onClick={() => setShowCameraModal('Pulang')}
                    className="bg-blue-500 text-white border border-blue-400 py-2.5 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5"
                  >
                    <Camera size={16} /> Absen Pulang
                  </button>
                </div>
              </div>

              <div>
                <h3 className="text-sm font-bold text-slate-800 mb-3">Aktivitas Terakhir</h3>
                <div className="space-y-2.5">
                  {logs.slice(0, 2).map((item) => (
                    <div key={item.id} className="p-3.5 border border-slate-100 rounded-xl flex justify-between items-center">
                      <div>
                        <p className="text-xs font-bold text-slate-800">{item.date}</p>
                        <p className="text-[11px] text-slate-500">Masuk: {item.in} • Pulang: {item.out}</p>
                      </div>
                      <span className="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">
                        {item.status}
                      </span>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          )}

          {/* 2. HALAMAN RIWAYAT */}
          {activeTab === 'riwayat' && (
            <div className="space-y-4">
              <h2 className="text-lg font-bold text-slate-800">Riwayat Presensi</h2>
              <div className="space-y-2.5">
                {logs.map((item) => (
                  <div key={item.id} className="p-4 border border-slate-100 rounded-xl flex items-center justify-between">
                    <div className="flex items-center gap-3">
                      <CheckCircle2 className="w-5 h-5 text-blue-600" />
                      <div>
                        <p className="text-sm font-semibold text-slate-800">{item.date}</p>
                        <p className="text-xs text-slate-500">Masuk {item.in} — Pulang {item.out}</p>
                      </div>
                    </div>
                    <span
                      className={`text-xs font-semibold px-2.5 py-1 rounded-lg ${
                        item.status === 'Hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600'
                      }`}
                    >
                      {item.status}
                    </span>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* 3. HALAMAN IZIN */}
          {activeTab === 'izin' && (
            <div className="space-y-4">
              <h2 className="text-lg font-bold text-slate-800">Pengajuan Izin / Cuti</h2>
              <form
                onSubmit={(e) => {
                  e.preventDefault();
                  alert('Pengajuan izin berhasil dikirim ke Admin!');
                }}
                className="space-y-3.5"
              >
                <div>
                  <label className="block text-xs font-semibold text-slate-700 mb-1">Jenis Pengajuan</label>
                  <select className="w-full p-2.5 text-sm border border-slate-200 rounded-xl">
                    <option>Izin Keperluan Pribadi</option>
                    <option>Sakit (Dengan Surat Dokter)</option>
                    <option>Cuti Tahunan</option>
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                  <input type="date" className="w-full p-2.5 text-sm border border-slate-200 rounded-xl" required />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                  <textarea
                    rows="3"
                    placeholder="Tuliskan alasan pengajuan..."
                    className="w-full p-2.5 text-sm border border-slate-200 rounded-xl"
                    required
                  />
                </div>
                <button type="submit" className="w-full py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold">
                  Kirim Pengajuan
                </button>
              </form>
            </div>
          )}

          {/* 4. HALAMAN PROFIL (Sesuai referensi Figma: tombol Edit Profil & Keluar) */}
          {activeTab === 'profil' && (
            <div className="space-y-6 pt-4">
              <div className="text-center">
                <div className="w-20 h-20 rounded-full bg-blue-100 text-blue-600 font-bold text-2xl flex items-center justify-center mx-auto mb-3">
                  FA
                </div>
                <h2 className="text-lg font-bold text-slate-800">{user?.name || 'Fatimah Azzahra'}</h2>
                <p className="text-xs text-slate-500">NIP. 19980412202601 • Staf Administrasi</p>
              </div>

              <div className="bg-slate-50 p-4 rounded-xl space-y-2.5 text-xs">
                <div className="flex justify-between">
                  <span className="text-slate-500">Email</span>
                  <span className="font-semibold text-slate-800">fatimah.azzahra@sipraka.id</span>
                </div>
                <div className="flex justify-between">
                  <span className="text-slate-500">Lokasi Penempatan</span>
                  <span className="font-semibold text-slate-800">Kantor Pusat</span>
                </div>
              </div>

              <div className="space-y-2.5">
                <button
                  onClick={() => alert('Membuka form Edit Profil')}
                  className="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold flex items-center justify-center gap-2"
                >
                  <Edit3 size={16} /> Edit Profil
                </button>
                <button
                  onClick={onLogout}
                  className="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-sm font-semibold flex items-center justify-center gap-2"
                >
                  <LogOut size={16} /> Keluar
                </button>
              </div>
            </div>
          )}
        </div>

        {/* BOTTOM NAVIGATION BAR (Beranda, Riwayat, Izin, Profil) */}
        <nav className="fixed bottom-0 w-full max-w-md bg-white border-t border-slate-100 grid grid-cols-4 py-2.5 px-2">
          {[
            { id: 'beranda', label: 'Beranda', icon: Home },
            { id: 'riwayat', label: 'Riwayat', icon: Clock },
            { id: 'izin', label: 'Izin', icon: FileText },
            { id: 'profil', label: 'Profil', icon: User },
          ].map((tab) => {
            const Icon = tab.icon;
            const isActive = activeTab === tab.id;
            return (
              <button
                key={tab.id}
                onClick={() => setActiveTab(tab.id)}
                className={`flex flex-col items-center gap-1 text-[11px] font-medium ${
                  isActive ? 'text-blue-600' : 'text-slate-400'
                }`}
              >
                <Icon size={20} />
                <span>{tab.label}</span>
              </button>
            );
          })}
        </nav>

        {/* Modal Selfie */}
        {showCameraModal && (
          <SelfieAttendanceModal
            type={showCameraModal}
            onClose={() => setShowCameraModal(null)}
            onSuccess={handleAttendanceSuccess}
          />
        )}
      </div>
    </div>
  );
}