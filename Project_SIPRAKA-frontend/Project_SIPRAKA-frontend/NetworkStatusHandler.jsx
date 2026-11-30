import React, { useState, useEffect } from 'react';
import { WifiOff, RefreshCw } from 'lucide-react';

export default function NetworkStatusHandler({ children }) {
  const [isOnline, setIsOnline] = useState(navigator.onLine);

  useEffect(() => {
    const handleOnline = () => setIsOnline(true);
    const handleOffline = () => setIsOnline(false);

    window.addEventListener('online', handleOnline);
    window.addEventListener('offline', handleOffline);

    return () => {
      window.removeEventListener('online', handleOnline);
      window.removeEventListener('offline', handleOffline);
    };
  }, []);

  if (!isOnline) {
    return (
      <div className="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-6 text-center">
        <div className="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-4">
          <WifiOff size={32} />
        </div>
        <h2 className="text-xl font-bold text-slate-800 mb-2">Koneksi Internet Terputus</h2>
        <p className="text-sm text-slate-500 max-w-xs mb-6">
          SIPRAKA membutuhkan koneksi internet aktif untuk memverifikasi lokasi GPS dan mengirim data presensi.
        </p>
        <button
          onClick={() => window.location.reload()}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm transition"
        >
          <RefreshCw size={16} />
          Coba Muat Ulang
        </button>
      </div>
    );
  }

  return <>{children}</>;
}