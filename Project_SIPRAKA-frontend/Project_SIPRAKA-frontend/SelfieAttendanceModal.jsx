import React, { useRef, useState, useEffect, useCallback } from 'react';
import { Camera, MapPin, AlertTriangle, RotateCcw, CheckCircle, X } from 'lucide-react';

// Fungsi Haversine untuk menghitung jarak (meter) antara karyawan & kantor
function calculateDistance(lat1, lon1, lat2, lon2) {
  const R = 6371e3; // Radius bumi dalam meter
  const toRad = (deg) => (deg * Math.PI) / 180;
  const dLat = toRad(lat2 - lat1);
  const dLon = toRad(lon2 - lon1);
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return Math.round(R * c);
}

export default function SelfieAttendanceModal({
  type = 'Masuk',
  officeLocation = { lat: -6.2, lng: 106.816666, maxRadius: 50 }, // Default dari pengaturan Admin
  onClose,
  onSuccess,
}) {
  const videoRef = useRef(null);
  const canvasRef = useRef(null);
  const streamRef = useRef(null); // FIX BUG: Gunakan ref agar cleanup pasti mematikan kamera

  const [photo, setPhoto] = useState(null);
  const [coords, setCoords] = useState(null);
  const [distance, setDistance] = useState(null);
  const [cameraError, setCameraError] = useState('');
  const [gpsError, setGpsError] = useState('');

  const stopCamera = useCallback(() => {
    if (streamRef.current) {
      streamRef.current.getTracks().forEach((track) => track.stop());
      streamRef.current = null;
    }
  }, []);

  const checkGPS = useCallback(() => {
    setGpsError('');
    if (!navigator.geolocation) {
      setGpsError('Perangkat Anda tidak mendukung fitur GPS.');
      return;
    }
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;
        const dist = calculateDistance(userLat, userLng, officeLocation.lat, officeLocation.lng);

        setDistance(dist);
        setCoords({
          lat: userLat.toFixed(6),
          lng: userLng.toFixed(6),
          accuracy: Math.round(position.coords.accuracy),
        });

        if (dist > officeLocation.maxRadius) {
          setGpsError(
            `Anda berada ${dist}m dari kantor (maksimal radius ${officeLocation.maxRadius}m).`
          );
        }
      },
      (err) => {
        if (err.code === err.PERMISSION_DENIED) {
          setGpsError('Izin lokasi ditolak. Aktifkan izin lokasi di pengaturan browser Anda.');
        } else {
          setGpsError('GPS mati atau sinyal tidak akurat. Nyalakan GPS dan coba lagi.');
        }
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
  }, [officeLocation]);

  const startCamera = useCallback(async () => {
    setCameraError('');
    stopCamera();
    try {
      const mediaStream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
        audio: false,
      });
      streamRef.current = mediaStream;
      if (videoRef.current) {
        videoRef.current.srcObject = mediaStream;
      }
    } catch (err) {
      setCameraError(
        err.name === 'NotAllowedError'
          ? 'Izin kamera ditolak. Harap izinkan akses kamera pada browser untuk selfie presensi.'
          : 'Kamera tidak ditemukan atau sedang digunakan oleh aplikasi lain.'
      );
    }
  }, [stopCamera]);

  useEffect(() => {
    checkGPS();
    startCamera();
    return () => stopCamera(); // Kamera otomatis mati saat komponen unmount / ditutup
  }, [checkGPS, startCamera, stopCamera]);

  const handleClose = () => {
    stopCamera();
    onClose();
  };

  const capturePhoto = () => {
    const video = videoRef.current;
    const canvas = canvasRef.current;
    if (!video || !canvas || video.videoWidth === 0) return;

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    setPhoto(canvas.toDataURL('image/jpeg', 0.85));
  };

  const handleSubmit = () => {
    if (!photo || !coords || gpsError) return;
    stopCamera();
    onSuccess({
      type,
      photo,
      coords,
      distance,
      timestamp: new Date().toISOString(),
    });
  };

  return (
    <div className="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
      <div className="bg-white w-full max-w-md rounded-2xl overflow-hidden shadow-xl">
        <div className="flex items-center justify-between px-5 py-4 border-b border-slate-100">
          <h3 className="font-bold text-slate-800">Presensi {type} - Foto Selfie</h3>
          <button onClick={handleClose} className="text-slate-400 hover:text-slate-600">
            <X size={20} />
          </button>
        </div>

        <div className="p-5 space-y-4">
          {gpsError ? (
            <div className="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3">
              <AlertTriangle className="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
              <div className="flex-1">
                <p className="text-xs font-semibold text-amber-800">Validasi Lokasi Gagal</p>
                <p className="text-xs text-amber-700 mt-0.5">{gpsError}</p>
                <button onClick={checkGPS} className="mt-2 text-xs font-semibold text-amber-900 underline">
                  Perbarui Lokasi GPS
                </button>
              </div>
            </div>
          ) : (
            <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center gap-2.5 text-xs text-emerald-700">
              <MapPin className="w-4 h-4 shrink-0" />
              {coords ? (
                <span>
                  Dalam Radius Kantor (<b>{distance}m</b> dari kantor)
                </span>
              ) : (
                <span>Mendeteksi titik koordinat GPS...</span>
              )}
            </div>
          )}

          {cameraError ? (
            <div className="p-6 rounded-xl bg-red-50 border border-red-200 text-center space-y-2">
              <AlertTriangle className="w-8 h-8 text-red-600 mx-auto" />
              <p className="text-sm font-bold text-red-800">Akses Kamera Bermasalah</p>
              <p className="text-xs text-red-600">{cameraError}</p>
              <button onClick={startCamera} className="mt-2 px-4 py-1.5 bg-red-600 text-white text-xs font-medium rounded-lg">
                Coba Lagi
              </button>
            </div>
          ) : (
            <div className="relative bg-slate-900 rounded-xl overflow-hidden aspect-[4/3]">
              {!photo ? (
                <video ref={videoRef} autoPlay playsInline muted className="w-full h-full object-cover -scale-x-100" />
              ) : (
                <img src={photo} alt="Preview Selfie" className="w-full h-full object-cover" />
              )}
              <canvas ref={canvasRef} className="hidden" />
            </div>
          )}

          {!cameraError && (
            <div className="flex gap-3">
              {!photo ? (
                <button
                  type="button"
                  onClick={capturePhoto}
                  disabled={!coords || Boolean(gpsError)}
                  className="w-full py-2.5 bg-blue-600 disabled:bg-slate-300 text-white rounded-xl text-sm font-semibold flex items-center justify-center gap-2"
                >
                  <Camera size={18} />
                  Ambil Foto Selfie
                </button>
              ) : (
                <>
                  <button
                    type="button"
                    onClick={() => setPhoto(null)}
                    className="flex-1 py-2.5 border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold flex items-center justify-center gap-2"
                  >
                    <RotateCcw size={16} /> Ulangi
                  </button>
                  <button
                    type="button"
                    onClick={handleSubmit}
                    disabled={!coords || Boolean(gpsError)}
                    className="flex-1 py-2.5 bg-emerald-600 disabled:bg-slate-300 text-white rounded-xl text-sm font-semibold flex items-center justify-center gap-2"
                  >
                    <CheckCircle size={16} /> Kirim Presensi
                  </button>
                </>
              )}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}