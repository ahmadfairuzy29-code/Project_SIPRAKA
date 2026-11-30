// src/services/api.js
const BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

// Helper untuk menyisipkan Bearer Token otomatis
async function request(endpoint, options = {}) {
  const token = localStorage.getItem('sipraka_token');
  const isFormData = options.body instanceof FormData;

  const headers = {
    ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
    ...options.headers,
  };

  const response = await fetch(`${BASE_URL}${endpoint}`, {
    ...options,
    headers,
  });

  if (response.status === 401) {
    localStorage.removeItem('sipraka_token');
    window.location.href = '/';
    throw new Error('Sesi Anda telah berakhir. Silakan login kembali.');
  }

  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.message || 'Terjadi kesalahan pada server.');
  }
  return data;
}

// Konversi DataURL (Base64) kamera ke File Blob untuk dikirim sebagai multipart/form-data
function dataURLtoBlob(dataurl) {
  const arr = dataurl.split(',');
  const mime = arr[0].match(/:(.*?);/)[1];
  const bstr = atob(arr[1]);
  let n = bstr.length;
  const u8arr = new Uint8Array(n);
  while (n--) {
    u8arr[n] = bstr.charCodeAt(n);
  }
  return new Blob([u8arr], { type: mime });
}

export const siprakaAPI = {
  // 1. Autentikasi
  login: async (email, password, role) => {
    const res = await request('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password, role }),
    });
    if (res.token) localStorage.setItem('sipraka_token', res.token);
    return res;
  },

  // 2. Karyawan: Kirim Presensi + Foto Selfie + GPS
  submitAttendance: async ({ type, photo, coords }) => {
    const formData = new FormData();
    formData.append('type', type.toLowerCase()); // 'masuk' | 'pulang'
    formData.append('latitude', coords.lat);
    formData.append('longitude', coords.lng);
    formData.append('photo', dataURLtoBlob(photo), `selfie_${Date.now()}.jpg`);

    return request('/attendance/submit', {
      method: 'POST',
      body: formData,
    });
  },

  getMyHistory: () => request('/attendance/history'),

  submitLeave: (payload) =>
    request('/leaves', {
      method: 'POST',
      body: JSON.stringify(payload),
    }),

  // 3. Admin: Statistik & Manajemen
  getAdminSummary: () => request('/admin/dashboard-summary'),
  getEmployees: () => request('/admin/employees'),
  approveLeave: (id, status) =>
    request(`/admin/leaves/${id}`, {
      method: 'PATCH',
      body: JSON.stringify({ status }), // 'approved' | 'rejected'
    }),
  updateOfficeSettings: (payload) =>
    request('/admin/settings/office', {
      method: 'PUT',
      body: JSON.stringify(payload),
    }),
};