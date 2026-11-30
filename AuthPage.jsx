import React, { useState } from 'react';
import { Lock, Mail, Eye, EyeOff, ShieldCheck } from 'lucide-react';

export default function AuthPage({ onLoginSuccess }) {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [role, setRole] = useState('karyawan'); // 'karyawan' | 'admin'
  const [showPass, setShowPass] = useState(false);
  const [error, setError] = useState('');

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!email || !password) {
      setError('Email/NIP dan kata sandi wajib diisi.');
      return;
    }
    setError('');
    // Simulasi login berhasil
    onLoginSuccess({ email, role, name: role === 'admin' ? 'Admin SIPRAKA' : 'Fatimah Azzahra' });
  };

  return (
    <div className="min-h-screen bg-slate-50 flex items-center justify-center p-4">
      <div className="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <div className="text-center mb-8">
          <div className="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white font-bold text-xl mb-3">
            S
          </div>
          <h1 className="text-2xl font-bold text-blue-600 tracking-tight">SIPRAKA</h1>
          <p className="text-sm text-slate-500 mt-1">Sistem Presensi & Absensi Karyawan</p>
        </div>

        {/* Toggle Role */}
        <div className="grid grid-cols-2 bg-slate-100 p-1 rounded-xl mb-6">
          <button
            type="button"
            onClick={() => setRole('karyawan')}
            className={`py-2 text-sm font-medium rounded-lg transition ${
              role === 'karyawan' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-500'
            }`}
          >
            Karyawan
          </button>
          <button
            type="button"
            onClick={() => setRole('admin')}
            className={`py-2 text-sm font-medium rounded-lg transition ${
              role === 'admin' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-500'
            }`}
          >
            Administrator
          </button>
        </div>

        {error && (
          <div className="mb-4 p-3 rounded-xl bg-red-50 border border-red-100 text-red-600 text-xs">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1.5">
              {role === 'karyawan' ? 'NIP atau Email Karyawan' : 'Email Admin'}
            </label>
            <div className="relative">
              <Mail className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
              <input
                type="text"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder={role === 'karyawan' ? 'Contoh: 19980412 / user@sipraka.id' : 'admin@sipraka.id'}
                className="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600"
              />
            </div>
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
            <div className="relative">
              <Lock className="w-4 h-4 text-slate-400 absolute left-3.5 top-3" />
              <input
                type={showPass ? 'text' : 'password'}
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                className="w-full pl-10 pr-10 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600"
              />
              <button
                type="button"
                onClick={() => setShowPass(!showPass)}
                className="absolute right-3.5 top-3 text-slate-400 hover:text-slate-600"
              >
                {showPass ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
              </button>
            </div>
          </div>

          <button
            type="submit"
            className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-sm transition flex items-center justify-center gap-2 mt-2"
          >
            <ShieldCheck className="w-4 h-4" />
            Masuk ke SIPRAKA
          </button>
        </form>
      </div>
    </div>
  );
}